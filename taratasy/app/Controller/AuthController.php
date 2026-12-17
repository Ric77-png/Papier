<?php

declare(strict_types=1);

namespace App\Controller;

use App\Controller\BaseController;
use flight\Session;
use App\services\EmailVerificationService;
use App\services\AuditLogService;

class AuthController extends BaseController
{
    private Session $session;

    public function __construct(
        \flight\Engine $app,
        ?\flight\database\SimplePdo $db,
        Session $session
    ) {
        parent::__construct($app, $db);
        $this->session = $session;
    }





    public function register(): void
    {
        $data = $this->app->request()->data;
        $errors = [];

        $nom = trim($data['nom'] ?? '');
        $prenom = trim($data['prenom'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['mot_de_passe'] ?? '';

        if ($nom === '') {
            $errors['nom'] = 'Le nom est obligatoire.';
        }

        if ($prenom === '') {
            $errors['prenom'] = 'Le prénom est obligatoire.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Adresse email invalide.';
        } elseif (
            $this->db->fetchField(
                "SELECT 1 FROM Utilisateur WHERE email = ? COLLATE NOCASE",
                [$email]
            )
        ) {
            $errors['email'] = 'Cet email est déjà utilisé.';
        }

        if (strlen($password) < 6) {
            $errors['mot_de_passe'] =
                'Le mot de passe doit contenir au moins 6 caractères.';
        }

        if (!empty($errors)) {
            $this->app->render('auth/register', [
                'errors' => $errors,
                'old' => $data,
                'nonce' => (string) $this->app->get('csp_nonce'),
            ]);
            return;
        }

        // Création du compte
        $this->db->runQuery(
            "INSERT INTO Utilisateur
         (nom, prenom, email, mot_de_passe, role, actif)
         VALUES (?, ?, ?, ?, 'utilisateur', 1)",
            [
                $nom,
                $prenom,
                $email,
                password_hash($password, PASSWORD_DEFAULT),
            ]
        );

        $userId = (int) $this->db->fetchField(
            "SELECT last_insert_rowid()"
        );

        // Génération du token de vérification
        $verificationService = new EmailVerificationService($this->db);
        $token = $verificationService->generateToken($userId);

        $lienVerification = '/verification-email/' . $token;

        // Connexion automatique de l'utilisateur
        $this->session->regenerate();
        $this->session->set('user_id', $userId);
        $this->session->set('user_role', 'utilisateur');
        $this->session->set('user_nom', $nom);
        $this->session->set('user_prenom', $prenom);

        // Affichage de la page de vérification
        $this->app->render('auth/verification', [
            'lienVerification' => $lienVerification,
            'email' => $email,
            'nonce' => (string) $this->app->get('csp_nonce'),
        ]);
    }




    public function registerForm(): void
    {
        $this->app->render('auth/register', [
            'errors' => [],
            'old' => [],
            'nonce' => (string) $this->app->get('csp_nonce'),
        ]);
    }

    public function loginForm(): void
    {
        $this->app->render('auth/login', [
            'errors' => [],
            'old' => [],
        ]);
    }



    public function login(): void
    {
        $data = $this->app->request()->data;

        $email = trim($data['email'] ?? '');
        $password = $data['mot_de_passe'] ?? '';

        $errors = [];
        $user = null;

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            $errors['connexion'] = 'Email ou mot de passe incorrect.';
        } else {
            $user = $this->db->fetchRow(
                "SELECT id, nom, prenom, email, mot_de_passe, role,
                    email_verified_at
             FROM Utilisateur
             WHERE email = ? AND actif = 1",
                [$email]
            );

            if (!$user || !password_verify($password, $user['mot_de_passe'])) {
                $errors['connexion'] = 'Email ou mot de passe incorrect.';
            } else {
                // Renouveler l'identifiant de session
                $this->session->regenerate();

                // Enregistrer les informations de l'utilisateur
                $this->session->set('user_id', (int) $user['id']);
                $this->session->set('user_role', $user['role']);
                $this->session->set('user_nom', $user['nom']);
                $this->session->set('user_prenom', $user['prenom']);

                // Redirection selon le rôle
                if ($user['role'] === 'administrateur') {
                    $this->app->redirect('/admin/tableau-de-bord');
                } elseif ($user['role'] === 'gestionnaire') {
                    $this->app->redirect('/clients');
                } else {
                    $this->app->redirect('/accueil');
                }

                return;
            }
        }

        // Enregistrer la tentative échouée
        $audit = new AuditLogService($this->db, $this->session);

        $audit->enregistrer(
            'CONNEXION_ECHOUEE',
            'Utilisateur',
            isset($user['id']) ? (int) $user['id'] : null,
            'Tentative de connexion échouée'
        );

        // Afficher les erreurs de connexion
        $this->app->render('auth/login', [
            'errors' => $errors,
            'old' => ['email' => $email],
        ]);
    }




    public function verifyEmail(string $token): void
    {
        $verificationService = new EmailVerificationService($this->db);
        $userId = $verificationService->verifyToken($token);

        if ($userId === false) {
            $this->app->render('auth/verification-result', [
                'success' => false,
                'message' => 'Ce lien est invalide ou a expiré.',
            ]);
            return;
        }

        // Récupérer les informations de l'utilisateur
        $user = $this->db->fetchRow(
            "SELECT id, nom, prenom, role
         FROM Utilisateur
         WHERE id = ? AND actif = 1",
            [$userId]
        );

        if (!$user) {
            $this->app->redirect('/');
            return;
        }

        // Créer la session
        $this->session->regenerate();
        $this->session->set('user_id', (int) $user['id']);
        $this->session->set('user_role', $user['role']);
        $this->session->set('user_nom', $user['nom']);
        $this->session->set('user_prenom', $user['prenom']);

        // Redirection vers l'accueil
        $this->app->redirect('/accueil');
    }

    public function verificationInfo(): void
    {
        $this->app->render('auth/verification-result', [
            'success' => false,
            'message' => 'Veuillez utiliser le lien de vérification affiché après votre inscription.',
        ]);
    }




    public function profileForm(): void
    {
        $userId = (int) $this->session->get('user_id');

        $user = $this->db->fetchRow(
            "SELECT id, nom, prenom, email, pending_email
         FROM Utilisateur
         WHERE id = ?",
            [$userId]
        );

        if (!$user) {
            $this->app->redirect('/');
            return;
        }

        $this->app->render('auth/profile', [
            'user' => $user,
            'user_role' => $this->session->get('user_role'),

            // Messages et erreurs temporaires
            'profileSuccess' => $this->session->get('profileSuccess'),
            'profileError' => $this->session->get('profileError'),
            'passwordSuccess' => $this->session->get('passwordSuccess'),
            'emailChangeLink' => $this->session->get('emailChangeLink'),

            // Données conservées après une erreur
            'errors' => $this->session->get('profileErrors') ?? [],
            'passwordErrors' => $this->session->get('passwordErrors') ?? [],
            'old' => $this->session->get('oldProfile') ?? [],
        ]);

        // Nettoyage des messages temporaires
        $this->session->set('profileSuccess', null);
        $this->session->set('profileError', null);
        $this->session->set('passwordSuccess', null);
        $this->session->set('profileErrors', null);
        $this->session->set('passwordErrors', null);
        $this->session->set('oldProfile', null);
        $this->session->set('emailChangeLink', null);
    }




    public function updateProfile(): void
    {
        $userId = (int) $this->session->get('user_id');
        $data = $this->app->request()->data;

        $nom = trim($data['nom'] ?? '');
        $prenom = trim($data['prenom'] ?? '');
        $email = trim($data['email'] ?? '');

        $errors = [];

        $user = $this->db->fetchRow(
            "SELECT email FROM Utilisateur WHERE id = ?",
            [$userId]
        );

        if (!$user) {
            $this->app->redirect('/profil');
            return;
        }

        $ancienEmail = (string) $user['email'];

        if ($nom === '') {
            $errors[] = 'Le nom est obligatoire.';
        }

        if ($prenom === '') {
            $errors[] = 'Le prénom est obligatoire.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Adresse email invalide.';
        } elseif (
            $this->db->fetchField(
                "SELECT 1 FROM Utilisateur
             WHERE email = ? COLLATE NOCASE AND id != ?",
                [$email, $userId]
            )
        ) {
            $errors[] = 'Cette adresse email est déjà utilisée.';
        }

        if (!empty($errors)) {
            $this->session->set('profileError', 'Impossible de modifier votre profil.');
            $this->session->set('profileErrors', $errors);
            $this->session->set('oldProfile', [
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
            ]);

            $this->app->redirect('/profil');
            return;
        }

        try {
            // Modifier immédiatement le nom et le prénom
            $this->db->runQuery(
                "UPDATE Utilisateur
             SET nom = ?, prenom = ?
             WHERE id = ?",
                [$nom, $prenom, $userId]
            );

            $this->session->set('user_nom', $nom);
            $this->session->set('user_prenom', $prenom);

            // Si l'adresse email a changé
            if (strcasecmp($email, $ancienEmail) !== 0) {
                $verificationService = new EmailVerificationService($this->db);

                $token = $verificationService->generateEmailChangeToken(
                    $userId,
                    $email
                );

                $lienVerification = '/profil/email/verification/' . $token;

                $this->session->set(
                    'profileSuccess',
                    'Vos informations ont été modifiées. Votre ancienne adresse email est conservée jusqu’à la confirmation de la nouvelle.'
                );

                $this->session->set('emailChangeLink', $lienVerification);
            } else {
                // Annuler une éventuelle demande de changement précédente
                $this->db->runQuery(
                    "DELETE FROM EmailChangeToken WHERE user_id = ?",
                    [$userId]
                );

                $this->db->runQuery(
                    "UPDATE Utilisateur
                 SET pending_email = NULL
                 WHERE id = ?",
                    [$userId]
                );

                $this->session->set('emailChangeLink', null);
                $this->session->set(
                    'profileSuccess',
                    'Votre profil a été modifié avec succès !'
                );
            }
        } catch (\Throwable $e) {
            $this->session->set(
                'profileError',
                'Une erreur est survenue lors de la modification de votre profil.'
            );

            $this->session->set('oldProfile', [
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
            ]);
        }

        $this->app->redirect('/profil');
    }


    public function verifyEmailChange(string $token): void
    {
        $verificationService = new EmailVerificationService($this->db);

        $success = $verificationService->verifyEmailChangeToken($token);

        if ($success) {
            $this->session->set(
                'profileSuccess',
                'Votre nouvelle adresse email a été confirmée avec succès !'
            );
        } else {
            $this->session->set(
                'profileError',
                'Le lien de confirmation est invalide ou a expiré. Vous pouvez demander un nouveau lien.'
            );
        }

        $this->app->redirect('/profil');
    }

    public function changePassword(): void
    {
        $userId = (int) $this->session->get('user_id');
        $data = $this->app->request()->data;

        $ancien = $data['ancien_mot_de_passe'] ?? '';
        $nouveau = $data['nouveau_mot_de_passe'] ?? '';
        $confirmation = $data['confirmation_mot_de_passe'] ?? '';

        $errors = [];

        $user = $this->db->fetchRow(
            "SELECT id, nom, prenom, email, mot_de_passe
         FROM Utilisateur
         WHERE id = ?",
            [$userId]
        );

        if (!$user || !password_verify($ancien, $user['mot_de_passe'])) {
            $errors[] = "L'ancien mot de passe est incorrect.";
        }

        if (strlen($nouveau) < 6) {
            $errors[] = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
        }

        if ($nouveau !== $confirmation) {
            $errors[] = "La confirmation du nouveau mot de passe ne correspond pas.";
        }

        if (!empty($errors)) {
            $this->session->set('passwordErrors', $errors);
            $this->app->redirect('/profil');
            return;
        }

        try {
            $motDePasseHash = password_hash($nouveau, PASSWORD_DEFAULT);

            $this->db->runQuery(
                "UPDATE Utilisateur
             SET mot_de_passe = ?
             WHERE id = ?",
                [$motDePasseHash, $userId]
            );

            $this->session->set(
                'passwordSuccess',
                'Votre mot de passe a été modifié avec succès !'
            );
        } catch (\Throwable $e) {
            $this->session->set(
                'passwordErrors',
                ['Une erreur est survenue lors du changement de mot de passe.']
            );
        }

        $this->app->redirect('/profil');
    }

    public function resendVerificationForm(): void
    {
        $this->app->render('auth/verification-resend', [
            'errors' => [],
            'old' => [],
            'nonce' => (string) $this->app->get('csp_nonce'),
        ]);
    }

    public function resendVerificationLink(): void
    {
        $data = $this->app->request()->data;
        $email = trim($data['email'] ?? '');
        $errors = [];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Veuillez saisir une adresse email valide.';
        }

        if ($errors !== []) {
            $this->app->render('auth/verification-resend', [
                'errors' => $errors,
                'old' => ['email' => $email],
                'nonce' => (string) $this->app->get('csp_nonce'),
            ]);
            return;
        }

        $user = $this->db->fetchRow(
            "SELECT id, email_verified_at
         FROM Utilisateur
         WHERE email = ? AND actif = 1",
            [$email]
        );

        if (!$user || $user['email_verified_at'] !== null) {
            $this->app->render('auth/verification-result', [
                'success' => false,
                'message' => 'Aucun compte non vérifié ne correspond à cette adresse email.',
            ]);
            return;
        }

        $verificationService = new EmailVerificationService($this->db);
        $token = $verificationService->generateToken((int) $user['id']);

        $this->app->render('auth/verification', [
            'lienVerification' => '/verification-email/' . $token,
            'email' => $email,
            'nonce' => (string) $this->app->get('csp_nonce'),
        ]);
    }
    public function logout(): void
    {
        // Vider les données de session
        $this->session->clear();

        // Détruire la session
        $sessionId = $this->session->id();
        if ($sessionId !== null) {
            $this->session->destroy($sessionId);
        }

        // Rediriger vers la connexion
        $this->app->redirect('/');
    }

}
