<?php

declare(strict_types=1);

namespace App\Services;

use flight\database\SimplePdo;
use flight\Session;

class AuditLogService
{
    public function __construct(
        private SimplePdo $db,
        private Session $session
    ) {}

    public function enregistrer(
        string $action,
        string $entite,
        ?int $entiteId = null,
        ?string $description = null
    ): void {
        $utilisateurId = $this->session->get('user_id');

        $this->db->runQuery(
            "INSERT INTO AuditLog (
                utilisateur_id,
                action,
                entite,
                entite_id,
                description,
                adresse_ip,
                user_agent
            ) VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $utilisateurId !== null ? (int) $utilisateurId : null,
                $action,
                $entite,
                $entiteId,
                $description,
                $_SERVER['REMOTE_ADDR'] ?? null,
                $_SERVER['HTTP_USER_AGENT'] ?? null
            ]
        );
    }
}
