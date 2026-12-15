<?php

declare(strict_types=1);

namespace App\Controller;

class CategoryController extends BaseController
{
    //  LISTE DES PRODUITS
    public function index(): void
    {
        // Jointure  table Produit avec Categorie pour avoir le nom de la catégorie
        $categories = $this->db->fetchAll(
            "SELECT * FROM Categorie WHERE deleted_at IS NULL ORDER BY nom"
        );

        $this->app->render('categories/index', [
            'categories' => $categories
        ]);
    }

    //  AFFICHER LE FORMULAIRE DE CRÉATION
    public function create(): void
    {
      

        $this->app->render('categories/create', [
            'errors' => [],
            'old' => []
        ]);
    }
        public function edit(string $id): void
    {
        $category = $this->db->fetchRow("SELECT * FROM Categorie WHERE id = ?", [$id]);
        if (!$category) {
            $this->app->notFound();
            return;
        }
        $this->app->render('categories/edit', [
            'category' => $category,
            'errors' => [],
            'old' => $category
        ]);
    }

    public function update(string $id): void
    {
        $data = $this->app->request()->data;
        $errors = [];

        if (empty(trim($data['nom'] ?? ''))) {
            $errors['nom'] = 'Le nom est obligatoire.';
        } else {
            // Unicité (en excluant la catégorie en cours de modification)
            $exists = $this->db->fetchField("SELECT 1 FROM Categorie WHERE nom = ? AND id != ?", [$data['nom'], $id]);
            if ($exists) {
                $errors['nom'] = 'Cette catégorie existe déjà.';
            }
        }

        if ($errors) {
            $category = $this->db->fetchRow("SELECT * FROM Categorie WHERE id = ?", [$id]);
            $this->app->render('categories/edit', [
                'category' => $category,
                'errors' => $errors,
                'old' => $data
            ]);
            return;
        }

        $this->db->runQuery(
            "UPDATE Categorie SET nom = ?, description = ? WHERE id = ?",
            [trim($data['nom']), $data['description'] ?? null, $id]
        );

        $this->app->redirect('/categories');
    }

    public function destroy(string $id): void
{
  $this->db->runQuery(
    "UPDATE Categorie SET deleted_at = ? WHERE id = ?",
    [$this->now(), $id]
);
    

    if ($produitsLies > 0) {
        
        $this->app->redirect('/categories'); 
        return;
    }

    
    $this->db->runQuery("UPDATE Categorie SET actif = 0 WHERE id = ?", [$id]);
    $this->app->redirect('/categories');
}

public function forceDelete(string $id): void
{
    $this->db->runQuery("DELETE FROM Categorie WHERE id = ?", [$id]);
    $this->app->redirect('/categories');
}

      //  ENREGISTRER LA NOUVELLE CATEGORIE
    public function store(): void
    {
        $data = $this->app->request()->data;
        $errors = [];

        // Validation
        if (empty(trim($data['nom'] ?? ''))) {
            $errors['nom'] = 'Le nom est obligatoire.';
        }
        else {
            // Vérifier l'unicité
            $exists = $this->db->fetchField("SELECT 1 FROM Categorie WHERE nom = ?", [$data['nom']]);
            if ($exists) {
                $errors['nom'] = 'Cette catégorie existe déjà.';
            }
        }

        if ($errors) {
            $this->app->render('categories/create', [
                'errors' => $errors,
                'old' => $data
            ]);
            return;
        }

        // Insertion
        $this->db->runQuery(
            "INSERT INTO Categorie ( nom, description, actif) 
             VALUES (?, ?, 1)",
            [
            
                trim($data['nom']),
                $data['description'] ?? null
        
            ]
        );

        $this->app->redirect('/categories');
    }
    

}