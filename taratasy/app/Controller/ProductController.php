<?php

declare(strict_types=1);

namespace App\Controller;

class ProductController extends BaseController
{
    //  LISTE DES PRODUITS
    public function index(): void
    {
        // Jointure  table Produit avec Categorie pour avoir le nom de la catégorie
        $products = $this->db->fetchAll(
            "SELECT p.*, c.nom AS categorie_nom 
             FROM Produit p 
             JOIN Categorie c ON p.categorie_id = c.id 
             WHERE p.deleted_at IS NULL AND c.deleted_at IS NULL 
             ORDER BY p.nom"
        );

        $this->app->render('products/index', [
            'products' => $products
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

        if (empty(trim($data['nom'] ?? ''))) $errors['nom'] = 'Le nom est obligatoire.';
        if (empty($data['categorie_id'])) $errors['categorie_id'] = 'La catégorie est obligatoire.';
        if (!isset($data['prix']) || !is_numeric($data['prix']) || $data['prix'] < 0) $errors['prix'] = 'Prix invalide.';
        if (!isset($data['quantite_stock']) || !is_numeric($data['quantite_stock']) || $data['quantite_stock'] < 0) $errors['quantite_stock'] = 'Stock invalide.';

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
                (int)$data['prix'],
                (int)$data['quantite_stock'],
                isset($data['seuil_alerte']) ? (int)$data['seuil_alerte'] : 5,
                $id
            ]
        );

        $this->app->redirect('/products');
    }

    public function destroy(string $id): void
    {
       
        $this->db->runQuery(
    "UPDATE Produit SET deleted_at = ? WHERE id = ?",
    [$this->now(), $id]
);
        $this->app->redirect('/products');
    }

    public function forceDelete(string $id): void
{
    $this->db->runQuery("DELETE FROM Produit WHERE id = ?", [$id]);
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
                (int)$data['prix'],
                (int)$data['quantite_stock'],
                isset($data['seuil_alerte']) ? (int)$data['seuil_alerte'] : 5
            ]
        );

        $this->app->redirect('/products');
    }

    public function AllProducts(): void {
        // Jointure  table Produit avec Categorie pour avoir le nom de la catégorie
        $products = $this->db->fetchAll(
            "SELECT p.*, c.nom AS categorie_nom 
             FROM Produit p 
             JOIN Categorie c ON p.categorie_id = c.id 
             WHERE p.actif = 1 
             ORDER BY p.nom"
        );

        $this->app->render('accueil/index', [
            'products' => $products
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