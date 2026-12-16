<?php

declare(strict_types=1);

namespace App\Services;

use flight\database\SimplePdo;

class EmailVerificationService
{
    public function __construct(
        private SimplePdo $db
    ) {
    }

    /**
     * Génère un token et enregistre uniquement son hash.
     */
    public function generateToken(int $userId): string
    {
        // Token aléatoire sécurisé
        $token = bin2hex(random_bytes(32));

        // Hash SHA-256 du token
        $tokenHash = hash('sha256', $token);

        // Supprimer l'ancien token éventuel
        $this->db->runQuery(
            "DELETE FROM EmailVerificationToken WHERE user_id = ?",
            [$userId]
        );

        // Enregistrer le nouveau token avec une expiration de 30 minutes
        $this->db->runQuery(
            "INSERT INTO EmailVerificationToken
                (user_id, token_hash, expires_at)
             VALUES (?, ?, datetime('now', '+30 minutes'))",
            [$userId, $tokenHash]
        );

        // Retourner le token original pour construire le lien
        return $token;
    }

    /**
     * Vérifie le token et valide l'adresse email.
     */
    public function verifyToken(string $token): int|false
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            return false;
        }

        $tokenHash = hash('sha256', $token);

        $verification = $this->db->fetchRow(
            "SELECT user_id
         FROM EmailVerificationToken
         WHERE token_hash = ?
         AND expires_at > CURRENT_TIMESTAMP",
            [$tokenHash]
        );

        if (!$verification) {
            return false;
        }

        $userId = (int) $verification['user_id'];

        $this->db->runQuery(
            "UPDATE Utilisateur
         SET email_verified_at = CURRENT_TIMESTAMP
         WHERE id = ? AND email_verified_at IS NULL",
            [$userId]
        );

        $this->db->runQuery(
            "DELETE FROM EmailVerificationToken WHERE user_id = ?",
            [$userId]
        );

        return $userId;
    }

    public function generateEmailChangeToken(
        int $userId,
        string $newEmail
    ): string {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);

        // Supprimer une éventuelle ancienne demande
        $this->db->runQuery(
            "DELETE FROM EmailChangeToken WHERE user_id = ?",
            [$userId]
        );

        $this->db->runQuery(
            "UPDATE Utilisateur
         SET pending_email = ?
         WHERE id = ?",
            [$newEmail, $userId]
        );

        $this->db->runQuery(
            "INSERT INTO EmailChangeToken
            (user_id, token_hash, new_email, expires_at)
         VALUES (?, ?, ?, datetime('now', '+30 minutes'))",
            [$userId, $tokenHash, $newEmail]
        );

        return $token;
    }

    /**
     * Confirme le changement d'adresse email.
     */
    public function verifyEmailChangeToken(string $token): bool
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            return false;
        }

        $tokenHash = hash('sha256', $token);

        $verification = $this->db->fetchRow(
            "SELECT user_id, new_email
         FROM EmailChangeToken
         WHERE token_hash = ?
         AND expires_at > CURRENT_TIMESTAMP",
            [$tokenHash]
        );

        if (!$verification) {
            return false;
        }

        $userId = (int) $verification['user_id'];
        $newEmail = $verification['new_email'];

        // Vérifier que la nouvelle adresse est toujours disponible
        $emailExists = $this->db->fetchField(
            "SELECT 1 FROM Utilisateur
         WHERE email = ? COLLATE NOCASE
         AND id != ?",
            [$newEmail, $userId]
        );

        if ($emailExists) {
            return false;
        }

        // Remplacer l'ancienne adresse uniquement après confirmation
        $this->db->runQuery(
            "UPDATE Utilisateur
         SET email = ?,
             pending_email = NULL,
             email_verified_at = CURRENT_TIMESTAMP
         WHERE id = ? AND pending_email = ?",
            [$newEmail, $userId, $newEmail]
        );

        $this->db->runQuery(
            "DELETE FROM EmailChangeToken WHERE user_id = ?",
            [$userId]
        );

        return true;
    }
}
