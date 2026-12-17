<?php

declare(strict_types=1);

namespace App\Controller;

use flight\Session;

class TrashController extends BaseController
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

    public function index(): void
    {
        $clients = $this->db->fetchAll(
            "SELECT id, nom, prenom, email, deleted_at FROM Utilisateur
             WHERE role = 'utilisateur' AND deleted_at IS NOT NULL
             ORDER BY deleted_at DESC"
        );
        $produits = $this->db->fetchAll(
            "SELECT id, nom, reference, deleted_at FROM Produit
             WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC"
        );
        $categories = $this->db->fetchAll(
            "SELECT id, nom, deleted_at FROM Categorie
             WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC"
        );

        $this->app->render('admin/trash', [
            'clients' => $clients,
            'produits' => $produits,
            'categories' => $categories,
            'user_role' => $this->session->get('user_role'),
        ]);
    }

    public function restore(string $type, string $id): void
    {
        $table = $this->tableFor($type);
        if ($table === null) {
            $this->app->notFound();
            return;
        }

        $this->db->runQuery(
            "UPDATE {$table} SET deleted_at = NULL WHERE id = ?",
            [$id]
        );

        $this->log('restauration', $type, (int)$id);
        $this->app->redirect('/admin/corbeille');
    }

    public function forceDelete(string $type, string $id): void
    {
        $table = $this->tableFor($type);
        if ($table === null) {
            $this->app->notFound();
            return;
        }

        $this->db->runQuery("DELETE FROM {$table} WHERE id = ?", [$id]);
        $this->log('suppression_definitive', $type, (int)$id);
        $this->app->redirect('/admin/corbeille');
    }

    private function tableFor(string $type): ?string
    {
        return match ($type) {
            'client' => 'Utilisateur',
            'produit' => 'Produit',
            'categorie' => 'Categorie',
            default => null,
        };
    }

    private function log(string $action, string $type, int $id): void
    {
        $userId = $this->session->get('user_id');
        $this->db->runQuery(
            "INSERT INTO AuditLog (utilisateur_id, action, cible_type, cible_id, date_action)
             VALUES (?, ?, ?, ?, datetime('now'))",
            [$userId, $action, $type, $id]
        );
    }
}