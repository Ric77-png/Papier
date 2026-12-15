<?php

declare(strict_types=1);

namespace App\Controller;

use App\Controller\BaseController;
use flight\Session;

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

        // Récupération de l'identifiant du nouvel utilisateur
        $userId = (int) $this->db->fetchField(
            "SELECT last_insert_rowid()"
        );

        // Récupération des informations du compte créé
        $user = $this->db->fetchRow(
            "SELECT id, nom, prenom, role
         FROM Utilisateur
         WHERE id = ? AND actif = 1",
            [$userId]
        );

        if (!$user) {
            throw new \RuntimeException(
                "Impossible de récupérer le compte nouvellement créé."
            );
        }

        // Initialisation de la session comme pour le login
        $this->session->regenerate();

        $this->session->set('user_id', (int) $user['id']);
        $this->session->set('user_role', $user['role']);
        $this->session->set('user_nom', $user['nom']);
        $this->session->set('user_prenom', $user['prenom']);

        // Message de succès pour l'accueil
        $this->session->set(
            'success_message',
            'Votre compte a été créé avec succès ! Bienvenue sur Taratasy.'
        );

        $this->app->redirect('/accueil');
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

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            $errors['connexion'] = 'Email ou mot de passe incorrect.';
        } else {
            $user = $this->db->fetchRow(
                "SELECT id, nom, prenom, email, mot_de_passe, role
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

                $role = $this->session->get('user_role');

                if ($role === 'administrateur') {
                    $this->app->redirect('/admin/tableau-de-bord');
                } elseif ($role === 'gestionnaire') {
                    $this->app->redirect('/clients');
                } else {
                    $this->app->redirect('/accueil');
                }

                return;
                return;
            }
        }

        $this->app->render('auth/login', [
            'errors' => $errors,
            'old' => ['email' => $email],
        ]);
    }


    public function profileForm(): void
    {
        $userId = (int) $this->session->get('user_id');

        $user = $this->db->fetchRow(
            "SELECT id, nom, prenom, email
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
    }

    public function updateProfile(): void
    {
        $userId = (int) $this->session->get('user_id');
        $data = $this->app->request()->data;

        $nom = trim($data['nom'] ?? '');
        $prenom = trim($data['prenom'] ?? '');
        $email = trim($data['email'] ?? '');

        $errors = [];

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
            $errors[] = 'Cet email est déjà utilisé.';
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
            $this->db->runQuery(
                "UPDATE Utilisateur
             SET nom = ?, prenom = ?, email = ?
             WHERE id = ?",
                [$nom, $prenom, $email, $userId]
            );

            $this->session->set('user_nom', $nom);
            $this->session->set('user_prenom', $prenom);

            $this->session->set(
                'profileSuccess',
                'Votre profil a été modifié avec succès !'
            );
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
