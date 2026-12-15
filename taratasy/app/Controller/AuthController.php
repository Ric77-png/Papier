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

        // Validation du nom
        if (empty(trim($data['nom'] ?? ''))) {
            $errors['nom'] = 'Le nom est obligatoire.';
        }

        // Validation du prénom
        if (empty(trim($data['prenom'] ?? ''))) {
            $errors['prenom'] = 'Le prénom est obligatoire.';
        }

        // Validation de l'email
        $email = trim($data['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Adresse email invalide.';
        } elseif (
            $this->db->fetchField(
                "SELECT 1 FROM Utilisateur WHERE email = ?",
                [$email]
            )
        ) {
            $errors['email'] = 'Cet email est déjà utilisé.';
        }

        // Validation du mot de passe
        $password = $data['mot_de_passe'] ?? '';

        if (strlen($password) < 6) {
            $errors['mot_de_passe'] =
                'Le mot de passe doit contenir au moins 6 caractères.';
        }

        // Validation de la confirmation
        if ($password !== ($data['confirmation'] ?? '')) {
            $errors['confirmation'] =
                'Les mots de passe ne correspondent pas.';
        }

        // En cas d'erreurs
        if (!empty($errors)) {
            $this->app->render('auth/register', [
                'errors' => $errors,
                'old' => $data,
            ]);
            return;
        }

        // Création du compte
        $this->db->runQuery(
            "INSERT INTO Utilisateur
        (nom, prenom, email, mot_de_passe, role, actif)
        VALUES (?, ?, ?, ?, 'utilisateur', 1)",
            [
                trim($data['nom']),
                trim($data['prenom']),
                $email,
                password_hash($password, PASSWORD_DEFAULT),
            ]
        );

        $this->app->redirect('/');
    }

    public function registerForm(): void
    {
        $this->app->render('auth/register', [
            'errors' => [],
            'old' => [],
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
