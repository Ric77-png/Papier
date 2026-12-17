<?php

declare(strict_types=1);

namespace App\Controller;

use flight\Session;

class ForgotPasswordController extends BaseController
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

    public function requestForm(): void
    {
        $this->app->render('auth/forgot_password', [
            'errors' => [],
            'old' => [],
            'message' => $this->session->get('forgot_message'),
        ]);
        $this->session->set('forgot_message', null);
    }

    public function request(): void
    {
        $data = $this->app->request()->data;
        $email = trim($data['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->app->render('auth/forgot_password', [
                'errors' => ['email' => 'Adresse email invalide.'],
                'old' => ['email' => $email],
                'message' => null,
            ]);
            return;
        }

        // Limite : 5 demandes par heure pour cet email
        $recent = (int) $this->db->fetchField(
            "SELECT COUNT(*) FROM PasswordReset pr
             JOIN Utilisateur u ON u.id = pr.utilisateur_id
             WHERE u.email = ? AND pr.created_at > datetime('now', '-1 hour')",
            [$email]
        );

        if ($recent >= 5) {
            $this->session->set('forgot_message', 'Trop de demandes. Réessayez dans une heure.');
            $this->app->redirect('/mot-de-passe-oublie');
            return;
        }

        $user = $this->db->fetchRow(
            "SELECT id FROM Utilisateur WHERE email = ? AND actif = 1",
            [$email]
        );

        if ($user) {
            $token = bin2hex(random_bytes(32));
            $hash = hash('sha256', $token);
            $expires = date('Y-m-d H:i:s', time() + 30 * 60);

            $this->db->runQuery(
                "INSERT INTO PasswordReset (utilisateur_id, token_hash, expires_at)
                 VALUES (?, ?, ?)",
                [(int)$user['id'], $hash, $expires]
            );

            // Envoi simulé : on écrit le lien dans un fichier log
            $link = '/reinitialiser/' . $token;
            $logDir = dirname(__DIR__, 2) . '/app/log';
            if (!is_dir($logDir)) {
                mkdir($logDir, 0775, true);
            }
            file_put_contents(
                $logDir . '/emails.log',
                date('c') . " Réinitialisation pour $email : $link\n",
                FILE_APPEND
            );
        }

        // Réponse identique que le compte existe ou non
        $this->session->set(
            'forgot_message',
            'Si un compte existe avec cette adresse, un lien de réinitialisation a été envoyé.'
        );
        $this->app->redirect('/mot-de-passe-oublie');
    }

    public function resetForm(string $token): void
    {
        $hash = hash('sha256', $token);
        $row = $this->db->fetchRow(
            "SELECT * FROM PasswordReset
             WHERE token_hash = ? AND used_at IS NULL AND expires_at > datetime('now')",
            [$hash]
        );

        if (!$row) {
            $this->app->render('auth/reset_password', [
                'errors' => ['global' => 'Lien invalide ou expiré.'],
                'token' => '',
            ]);
            return;
        }

        $this->app->render('auth/reset_password', [
            'errors' => [],
            'token' => $token,
        ]);
    }

    public function reset(): void
    {
        $data = $this->app->request()->data;
        $token = $data['token'] ?? '';
        $password = $data['mot_de_passe'] ?? '';
        $confirm = $data['confirmation'] ?? '';

        $errors = [];
        if (strlen($password) < 6) {
            $errors['mot_de_passe'] = 'Le mot de passe doit contenir au moins 6 caractères.';
        }
        if ($password !== $confirm) {
            $errors['confirmation'] = 'La confirmation ne correspond pas.';
        }

        $hash = hash('sha256', $token);
        $row = $this->db->fetchRow(
            "SELECT * FROM PasswordReset
             WHERE token_hash = ? AND used_at IS NULL AND expires_at > datetime('now')",
            [$hash]
        );

        if (!$row) {
            $errors['global'] = 'Lien invalide ou expiré.';
        }

        if ($errors) {
            $this->app->render('auth/reset_password', [
                'errors' => $errors,
                'token' => $token,
            ]);
            return;
        }

        $this->db->runQuery(
            "UPDATE Utilisateur SET mot_de_passe = ? WHERE id = ?",
            [password_hash($password, PASSWORD_DEFAULT), (int)$row['utilisateur_id']]
        );

        $this->db->runQuery(
            "UPDATE PasswordReset SET used_at = datetime('now') WHERE id = ?",
            [(int)$row['id']]
        );

        $this->app->redirect('/');
    }
}