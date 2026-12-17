<?php

declare(strict_types=1);

namespace App\Controller;

use App\Utils\ListQuery;
use flight\Session;
use App\services\AuditLogService;

class ProductController extends BaseController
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
    //  LISTE DES PRODUITS
    public function index(): void
    {
        $userRole = $this->session->get('user_role');
        $lowStockCount = 0;
        if (in_array($userRole, ['gestionnaire', 'administrateur'], true)) {
            $lowStockCount = (int) $this->db->fetchField(
                "SELECT COUNT(*)
                 FROM Produit p
                 JOIN Categorie c ON p.categorie_id = c.id
                 WHERE p.actif = 1
                   AND p.deleted_at IS NULL
                   AND c.deleted_at IS NULL
                   AND p.quantite_stock <= p.seuil_alerte"
            );
        }

        $query = $this->app->request()->query->getData();
        $q = ListQuery::text($query, 'q');
        $categoryId = ListQuery::text($query, 'category', 12);
        if ($categoryId !== '' && !ctype_digit($categoryId)) {
            $categoryId = '';
        }
        $status = ListQuery::text($query, 'status', 12);
        if (!in_array($status, ['', 'available', 'low'], true)) {
            $status = '';
        }
        $sortColumns = [
            'reference' => 'p.reference',
            'nom' => 'p.nom',
            'categorie' => 'c.nom',
            'prix' => 'p.prix',
            'stock' => 'p.quantite_stock',
        ];
        [$sort, $direction, $orderBy] = ListQuery::sort($query, $sortColumns, 'nom');
        $where = ['p.actif = 1', 'p.deleted_at IS NULL', 'c.deleted_at IS NULL'];
        $params = [];
        if ($q !== '') {
            $where[] = '(p.nom LIKE ? OR p.reference LIKE ? OR p.description LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like);
        }
        if ($categoryId !== '') {
            $where[] = 'p.categorie_id = ?';
            $params[] = $categoryId;
        }
        if ($status === 'low') {
            $where[] = 'p.quantite_stock <= p.seuil_alerte';
        } elseif ($status === 'available') {
            $where[] = 'p.quantite_stock > p.seuil_alerte';
        }

        $products = $this->db->fetchAll(
            "SELECT p.*, c.nom AS categorie_nom
             FROM Produit p
             JOIN Categorie c ON p.categorie_id = c.id
             WHERE " . implode(' AND ', $where) . "
             ORDER BY {$orderBy}, p.id ASC",
            $params
        );
        $categories = $this->db->fetchAll("SELECT id, nom FROM Categorie WHERE actif = 1 AND deleted_at IS NULL ORDER BY nom");
        $queryParams = ['q' => $q, 'category' => $categoryId, 'status' => $status, 'sort' => $sort, 'direction' => $direction];

        $this->app->render('products/index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => ['q' => $q, 'category' => $categoryId, 'status' => $status],
            'sort' => $sort,
            'direction' => $direction,
            'sortLinks' => ListQuery::sortLinks('/products', $queryParams, $sortColumns, $sort, $direction),
            'resetUrl' => '/products',
            'user_role' => $userRole,
            'lowStockCount' => $lowStockCount,
        ]);
    }

    //  AFFICHER LE FORMULAIRE DE CRÉATION
    public function create(): void
    {
        //  la liste des catégories pour liste  déroulante
        $categories = $this->db->fetchAll("SELECT id, nom FROM Categorie WHERE actif = 1 ORDER BY nom");

        $this->app->render('products/create', [
            'categories' => $categories,
            'errors' => [],
            'old' => []
        ]);
    }

    public function edit(string $id): void
    {
        $product = $this->db->fetchRow("SELECT * FROM Produit WHERE id = ? AND deleted_at IS NULL", [$id]);
        if (!$product) {
            $this->app->notFound();
            return;
        }
        $categories = $this->db->fetchAll("SELECT id, nom FROM Categorie WHERE actif = 1 ORDER BY nom");

        $this->app->render('products/edit', [
            'product' => $product,
            'categories' => $categories,
            'errors' => [],
            'old' => $product
        ]);
    }

    public function update(string $id): void
    {
        $data = $this->app->request()->data;
        $errors = [];

        if (empty(trim($data['nom'] ?? '')))
            $errors['nom'] = 'Le nom est obligatoire.';
        if (empty($data['categorie_id']))
            $errors['categorie_id'] = 'La catégorie est obligatoire.';
        if (!isset($data['prix']) || !is_numeric($data['prix']) || $data['prix'] < 0)
            $errors['prix'] = 'Prix invalide.';
        if (!isset($data['quantite_stock']) || !is_numeric($data['quantite_stock']) || $data['quantite_stock'] < 0)
            $errors['quantite_stock'] = 'Stock invalide.';

        if ($errors) {
            $product = $this->db->fetchRow("SELECT * FROM Produit WHERE id = ? AND deleted_at IS NULL", [$id]);
            $categories = $this->db->fetchAll("SELECT id, nom FROM Categorie WHERE actif = 1 AND deleted_at IS NULL ORDER BY nom");
            $this->app->render('products/edit', [
                'product' => $product,
                'categories' => $categories,
                'errors' => $errors,
                'old' => $data
            ]);
            return;
        }

        $this->db->runQuery(
            "UPDATE Produit SET categorie_id = ?, nom = ?, description = ?, reference = ?, prix = ?, quantite_stock = ?, seuil_alerte = ? WHERE id = ?",
            [
                $data['categorie_id'],
                trim($data['nom']),
                $data['description'] ?? null,
                $data['reference'] ?? null,
                (int) $data['prix'],
                (int) $data['quantite_stock'],
                isset($data['seuil_alerte']) ? (int) $data['seuil_alerte'] : 5,
                $id
            ]
        );

        $this->app->redirect('/products');
    }


    public function destroy(string $id): void
    {
        $product = $this->db->fetchRow(
            "SELECT id, nom FROM Produit
         WHERE id = ? AND deleted_at IS NULL",
            [$id]
        );

        if (!$product) {
            $this->app->notFound();
            return;
        }

        $this->db->runQuery(
            "UPDATE Produit SET deleted_at = ? WHERE id = ?",
            [$this->now(), $id]
        );

        $audit = new AuditLogService($this->db, $this->session);

        $audit->enregistrer(
            'SUPPRESSION_LOGIQUE',
            'Produit',
            (int) $product['id'],
            'Suppression logique du produit : ' . $product['nom']
        );

        $this->app->redirect('/products');
    }



    public function forceDelete(string $id): void
    {
        $product = $this->db->fetchRow(
            "SELECT id, nom FROM Produit WHERE id = ?",
            [$id]
        );

        if (!$product) {
            $this->app->notFound();
            return;
        }

        // Vérifier si le produit est utilisé dans une commande
        $utilise = $this->db->fetchRow(
            "SELECT id FROM LigneCommande
         WHERE produit_id = ?
         LIMIT 1",
            [$id]
        );

        if ($utilise) {
            $this->session->set(
                'error',
                'Impossible de supprimer définitivement ce produit : il est associé à une ou plusieurs commandes.'
            );

            $this->app->redirect('/products');
            return;
        }

        // Suppression définitive
        $this->db->runQuery(
            "DELETE FROM Produit WHERE id = ?",
            [$id]
        );

        // Enregistrement dans les logs
        $audit = new AuditLogService($this->db, $this->session);

        $audit->enregistrer(
            'SUPPRESSION_DEFINITIVE',
            'Produit',
            (int) $product['id'],
            'Suppression définitive du produit : ' . $product['nom']
        );

        $this->app->redirect('/products');
    }


    public function show(string $id): void
    {
        $product = $this->db->fetchRow(
            "SELECT p.*, c.nom AS categorie_nom
         FROM Produit p
         JOIN Categorie c ON p.categorie_id = c.id
         WHERE p.id = ? AND p.deleted_at IS NULL AND c.deleted_at IS NULL",
            [$id]
        );

        if (!$product) {
            $this->app->notFound();
            return;
        }

        $this->app->render('products/show', ['product' => $product]);
    }

    //  ENREGISTRER LE NOUVEAU PRODUIT
    public function store(): void
    {
        $data = $this->app->request()->data;
        $errors = [];

        // Validation
        if (empty(trim($data['nom'] ?? ''))) {
            $errors['nom'] = 'Le nom est obligatoire.';
        }
        if (empty($data['categorie_id'])) {
            $errors['categorie_id'] = 'La catégorie est obligatoire.';
        }
        if (!isset($data['prix']) || !is_numeric($data['prix']) || $data['prix'] < 0) {
            $errors['prix'] = 'Le prix doit être un nombre positif.';
        }
        if (!isset($data['quantite_stock']) || !is_numeric($data['quantite_stock']) || $data['quantite_stock'] < 0) {
            $errors['quantite_stock'] = 'Le stock doit être un nombre positif.';
        }

        if ($errors) {
            $categories = $this->db->fetchAll("SELECT id, nom FROM Categorie WHERE actif = 1 ORDER BY nom");
            $this->app->render('products/create', [
                'categories' => $categories,
                'errors' => $errors,
                'old' => $data
            ]);
            return;
        }

        // Insertion
        $this->db->runQuery(
            "INSERT INTO Produit (categorie_id, nom, description, reference, prix, quantite_stock, seuil_alerte, actif) 
             VALUES (?, ?, ?, ?, ?, ?, ?, 1)",
            [
                $data['categorie_id'],
                trim($data['nom']),
                $data['description'] ?? null,
                $data['reference'] ?? null,
                (int) $data['prix'],
                (int) $data['quantite_stock'],
                isset($data['seuil_alerte']) ? (int) $data['seuil_alerte'] : 5
            ]
        );

        $this->app->redirect('/products');
    }

    public function AllProducts(): void
    {
        $query = $this->app->request()->query->getData();
        $q = ListQuery::text($query, 'q');
        $categoryId = ListQuery::text($query, 'category', 12);
        if ($categoryId !== '' && !ctype_digit($categoryId)) {
            $categoryId = '';
        }
        $status = ListQuery::text($query, 'status', 12);
        if (!in_array($status, ['', 'available', 'low'], true)) {
            $status = '';
        }
        $sortColumns = [
            'reference' => 'p.reference',
            'nom' => 'p.nom',
            'categorie' => 'c.nom',
            'prix' => 'p.prix',
            'stock' => 'p.quantite_stock',
        ];
        [$sort, $direction, $orderBy] = ListQuery::sort($query, $sortColumns, 'nom');
        $where = ['p.actif = 1'];
        $params = [];
        if ($q !== '') {
            $where[] = '(p.nom LIKE ? OR p.reference LIKE ? OR p.description LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like);
        }
        if ($categoryId !== '') {
            $where[] = 'p.categorie_id = ?';
            $params[] = $categoryId;
        }
        if ($status === 'low') {
            $where[] = 'p.quantite_stock <= p.seuil_alerte';
        } elseif ($status === 'available') {
            $where[] = 'p.quantite_stock > p.seuil_alerte';
        }
        $products = $this->db->fetchAll(
            "SELECT p.*, c.nom AS categorie_nom
             FROM Produit p
             JOIN Categorie c ON p.categorie_id = c.id
             WHERE p.deleted_at IS NULL AND c.deleted_at IS NULL AND " . implode(' AND ', $where) . "
             ORDER BY {$orderBy}, p.id ASC",
            $params
        );
        $categories = $this->db->fetchAll("SELECT id, nom FROM Categorie WHERE actif = 1 AND deleted_at IS NULL ORDER BY nom");
        $queryParams = ['q' => $q, 'category' => $categoryId, 'status' => $status, 'sort' => $sort, 'direction' => $direction];

        $this->app->render('accueil/index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => ['q' => $q, 'category' => $categoryId, 'status' => $status],
            'sort' => $sort,
            'direction' => $direction,
            'sortLinks' => ListQuery::sortLinks('/accueil', $queryParams, $sortColumns, $sort, $direction),
            'resetUrl' => '/accueil',
            'user_role' => $this->session->get('user_role'),
            'prenom' => $this->session->get('user_prenom'),
        ]);
    }

    public function detailProduit(string $id): void
    {
        $product = $this->db->fetchRow(
            "SELECT p.*, c.nom AS categorie_nom
         FROM Produit p
         JOIN Categorie c ON p.categorie_id = c.id
         WHERE p.id = ? AND p.actif = 1",
            [$id]
        );

        if (!$product) {
            $this->app->notFound();
            return;
        }

        $this->app->render('accueil/detail', ['product' => $product]);
    }

}