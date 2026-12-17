<?php

declare(strict_types=1);

namespace App\Controller;

use App\Controller\BaseController;
use App\Utils\ListQuery;

use flight\Session;
use App\services\AuditLogService;

class ClientController extends BaseController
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
        $query = $this->app->request()->query->getData();
        $q = ListQuery::text($query, 'q');
        $dateFrom = ListQuery::date(ListQuery::text($query, 'date_from', 10));
        $dateTo = ListQuery::date(ListQuery::text($query, 'date_to', 10));
        $sortColumns = [
            'id' => 'id',
            'nom' => 'nom',
            'prenom' => 'prenom',
            'email' => 'email',
            'date' => 'date_creation',
        ];
        [$sort, $direction, $orderBy] = ListQuery::sort($query, $sortColumns, 'nom');
        $where = ["role = 'utilisateur'", 'actif = 1'];
        $params = [];
        if ($q !== '') {
            $where[] = '(nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR telephone LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like, $like);
        }
        if ($dateFrom !== '') {
            $where[] = 'date(date_creation) >= date(?)';
            $params[] = $dateFrom;
        }
        if ($dateTo !== '') {
            $where[] = 'date(date_creation) <= date(?)';
            $params[] = $dateTo;
        }
        $whereSql = implode(' AND ', $where);

        $page = (int) ($query['page'] ?? 1);
        if ($page < 1) {
            $page = 1;
        }
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        // Compter le total avec les filtres actifs
        $total = (int) $this->db->fetchField(
            "SELECT COUNT(*) FROM Utilisateur WHERE {$whereSql} AND deleted_at IS NULL",
            $params
        );
        $totalPages = (int) ceil($total / $perPage);
        if ($totalPages < 1) {
            $totalPages = 1;
        }

        // Récupérer la page demandée avec les filtres et le tri actifs
        $clients = $this->db->fetchAll(
            "SELECT * FROM Utilisateur WHERE {$whereSql} AND deleted_at IS NULL
             ORDER BY {$orderBy}, id ASC LIMIT ? OFFSET ?",
            array_merge($params, [$perPage, $offset])
        );

        $queryParams = ['q' => $q, 'date_from' => $dateFrom, 'date_to' => $dateTo, 'sort' => $sort, 'direction' => $direction];
        $pagination = [
            'previous' => $page > 1 ? ListQuery::url('/clients', array_merge($queryParams, ['page' => $page - 1])) : null,
            'next' => $page < $totalPages ? ListQuery::url('/clients', array_merge($queryParams, ['page' => $page + 1])) : null,
        ];

        $this->app->render('clients/index', [
            'clients' => $clients,
            'page' => $page,
            'totalPages' => $totalPages,
            'filters' => ['q' => $q, 'date_from' => $dateFrom, 'date_to' => $dateTo],
            'sort' => $sort,
            'direction' => $direction,
            'sortLinks' => ListQuery::sortLinks('/clients', $queryParams, $sortColumns, $sort, $direction),
            'pagination' => $pagination,
            'resetUrl' => '/clients',
            'user_role' => $this->session->get('user_role'),
        ]);
    }

    public function show(string $id): void
    {
        $client = $this->db->fetchRow(
            "SELECT * FROM Utilisateur WHERE id = ? AND role = 'utilisateur' AND deleted_at IS NULL",
            [$id]
        );

        if (!$client) {
            $this->app->notFound();
            return;
        }

        $this->app->render('clients/show', ['client' => $client]);
    }

    public function create(): void
    {
        $this->app->render('clients/create', [
            'errors' => [],
            'old' => [],
        ]);
    }

    public function store(): void
    {
        $data = $this->app->request()->data;
        $errors = [];

        // Validation serveur
        if (empty(trim($data['nom'] ?? ''))) {
            $errors['nom'] = 'Le nom est obligatoire.';
        }
        if (empty(trim($data['prenom'] ?? ''))) {
            $errors['prenom'] = 'Le prénom est obligatoire.';
        }
        if (empty($data['email'] ?? '') || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email invalide.';
        } elseif ($this->db->fetchField("SELECT 1 FROM Utilisateur WHERE email = ?", [$data['email']])) {
            $errors['email'] = 'Cet email est déjà utilisé.';
        }
        if (empty($data['mot_de_passe'] ?? '') || strlen($data['mot_de_passe']) < 6) {
            $errors['mot_de_passe'] = 'Le mot de passe doit faire au moins 6 caractères.';
        }

        if ($errors) {
            $this->app->render('clients/create', ['errors' => $errors, 'old' => $data]);
            return;
        }

        // Insertion
        $this->db->runQuery(
            "INSERT INTO Utilisateur (nom, prenom, email, mot_de_passe, telephone, role, date_creation, actif) 
             VALUES (?, ?, ?, ?, ?, 'utilisateur', datetime('now'), 1)",
            [
                trim($data['nom']),
                trim($data['prenom']),
                $data['email'],
                password_hash($data['mot_de_passe'], PASSWORD_DEFAULT),
                !empty($data['telephone']) ? trim($data['telephone']) : null,
            ]
        );


        $this->app->redirect('/clients');
    }

    public function edit(string $id): void
    {
        $client = $this->db->fetchRow(
            "SELECT * FROM Utilisateur 
             WHERE id = ? AND role = 'utilisateur' AND deleted_at IS NULL",
            [$id]
        );

        if (!$client) {
            $this->app->notFound();
            return;
        }

        $this->app->render('clients/edit', [
            'client' => $client,
            'errors' => [],
            'old' => $client,
        ]);
    }

    public function update(string $id): void
    {
        $client = $this->db->fetchRow(
            "SELECT * FROM Utilisateur 
             WHERE id = ? AND role = 'utilisateur' AND deleted_at IS NULL",
            [$id]
        );

        if (!$client) {
            $this->app->notFound();
            return;
        }

        $data = $this->app->request()->data;
        $errors = [];

        // Validation serveur
        if (empty(trim($data['nom'] ?? ''))) {
            $errors['nom'] = 'Le nom est obligatoire.';
        }
        if (empty(trim($data['prenom'] ?? ''))) {
            $errors['prenom'] = 'Le prénom est obligatoire.';
        }
        if (empty($data['email'] ?? '') || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email invalide.';
        } elseif ($data['email'] !== $client['email']) {
            $exists = $this->db->fetchField(
                "SELECT 1 FROM Utilisateur WHERE email = ? AND id != ?",
                [$data['email'], $id]
            );
            if ($exists) {
                $errors['email'] = 'Cet email est déjà utilisé par un autre compte.';
            }
        }
        if (!empty($data['mot_de_passe']) && strlen($data['mot_de_passe']) < 6) {
            $errors['mot_de_passe'] = 'Le mot de passe doit faire au moins 6 caractères.';
        }

        if ($errors) {
            $this->app->render('clients/edit', [
                'client' => $client,
                'errors' => $errors,
                'old' => $data,
            ]);
            return;
        }

        // Requête UPDATE
        $sql = "UPDATE Utilisateur 
                SET nom = ?, prenom = ?, email = ?, telephone = ?";
        $params = [
            trim($data['nom']),
            trim($data['prenom']),
            $data['email'],
            !empty($data['telephone']) ? trim($data['telephone']) : null,
        ];

        if (!empty($data['mot_de_passe'])) {
            $sql .= ", mot_de_passe = ?";
            $params[] = password_hash($data['mot_de_passe'], PASSWORD_DEFAULT);
        }

        $sql .= " WHERE id = ? AND role = 'utilisateur'";
        $params[] = $id;

        $this->db->runQuery($sql, $params);


        $this->app->redirect('/clients');
    }


    public function destroy(string $id): void
    {
        $client = $this->db->fetchRow(
            "SELECT id, nom, prenom
         FROM Utilisateur
         WHERE id = ? AND role = 'utilisateur' AND deleted_at IS NULL",
            [$id]
        );

        if (!$client) {
            $this->app->notFound();
            return;
        }

        $this->db->runQuery(
            "UPDATE Utilisateur SET deleted_at = ? WHERE id = ?",
            [$this->now(), $id]
        );

        $audit = new AuditLogService($this->db, $this->session);

        $audit->enregistrer(
            'SUPPRESSION_LOGIQUE',
            'Utilisateur',
            (int) $client['id'],
            'Suppression logique du client : ' . $client['prenom'] . ' ' . $client['nom']
        );

        $this->app->redirect('/clients');
    }


    public function forceDelete(string $id): void
    {
        $client = $this->db->fetchRow(
            "SELECT id, nom, prenom
         FROM Utilisateur
         WHERE id = ? AND role = 'utilisateur'",
            [$id]
        );

        if (!$client) {
            $this->app->notFound();
            return;
        }

        // Vérifier si le client possède des commandes
        $commande = $this->db->fetchRow(
            "SELECT id
         FROM Commande
         WHERE utilisateur_id = ?
         LIMIT 1",
            [$id]
        );

        if ($commande) {
            $this->session->set(
                'error',
                'Impossible de supprimer définitivement ce client : il possède une ou plusieurs commandes.'
            );

            $this->app->redirect('/clients');
            return;
        }

        // Suppression définitive
        $this->db->runQuery(
            "DELETE FROM Utilisateur WHERE id = ? AND role = 'utilisateur'",
            [$id]
        );

        // Enregistrement dans AuditLog
        $audit = new AuditLogService($this->db, $this->session);

        $audit->enregistrer(
            'SUPPRESSION_DEFINITIVE',
            'Utilisateur',
            (int) $client['id'],
            'Suppression définitive du client : ' . $client['prenom'] . ' ' . $client['nom']
        );

        $this->app->redirect('/clients');
    }
}