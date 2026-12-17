<?php

declare(strict_types=1);

namespace App\Controller;

class AdminJournalController extends BaseController
{
    public function index(): void
    {
        // Récupération des paramètres GET
        $query = $this->app->request()->query->getData();

        $action = trim((string) ($query['action'] ?? ''));
        $entite = trim((string) ($query['entite'] ?? ''));
        $recherche = trim((string) ($query['q'] ?? ''));

        $page = max(1, (int) ($query['page'] ?? 1));
        $perPage = 15;
        $offset = ($page - 1) * $perPage;

        // Construction des filtres
        $where = [];
        $params = [];

        if ($action !== '') {
            $where[] = 'a.action = ?';
            $params[] = $action;
        }

        if ($entite !== '') {
            $where[] = 'a.entite = ?';
            $params[] = $entite;
        }

        if ($recherche !== '') {
            $where[] = "(
                a.description LIKE ?
                OR u.nom LIKE ?
                OR u.prenom LIKE ?
                OR u.email LIKE ?
                OR CAST(a.entite_id AS TEXT) LIKE ?
            )";

            $mot = '%' . $recherche . '%';

            array_push(
                $params,
                $mot,
                $mot,
                $mot,
                $mot,
                $mot
            );
        }

        $condition = $where
            ? ' WHERE ' . implode(' AND ', $where)
            : '';

        // Nombre total d'événements
        $total = (int) $this->db->fetchField(
            "SELECT COUNT(*)
             FROM AuditLog a
             LEFT JOIN Utilisateur u
                ON u.id = a.utilisateur_id"
            . $condition,
            $params
        );

        // Pagination
        $totalPages = max(1, (int) ceil($total / $perPage));

        if ($page > $totalPages) {
            $page = $totalPages;
            $offset = ($page - 1) * $perPage;
        }

        // Récupération des événements
        $journal = $this->db->fetchAll(
            "SELECT
                a.id,
                a.action,
                a.entite,
                a.entite_id,
                a.description,
                a.adresse_ip,
                a.date_action,
                u.nom,
                u.prenom,
                u.email
             FROM AuditLog a
             LEFT JOIN Utilisateur u
                ON u.id = a.utilisateur_id"
            . $condition .
            " ORDER BY a.date_action DESC, a.id DESC
              LIMIT ? OFFSET ?",
            array_merge($params, [$perPage, $offset])
        );

        // Actions et entités disponibles pour les filtres
        $actions = $this->db->fetchAll(
            "SELECT DISTINCT action
             FROM AuditLog
             ORDER BY action"
        );

        $entites = $this->db->fetchAll(
            "SELECT DISTINCT entite
             FROM AuditLog
             ORDER BY entite"
        );

        // Affichage
        $this->app->render('admin/journal', [
            'journal' => $journal,
            'actions' => $actions,
            'entites' => $entites,
            'filters' => [
                'action' => $action,
                'entite' => $entite,
                'q' => $recherche,
            ],
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
        ]);
    }
}
