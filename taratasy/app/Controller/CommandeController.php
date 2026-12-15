<?php

declare(strict_types=1);

namespace App\Controller;

use flight\Engine;
use flight\database\SimplePdo;
use flight\Session;

class CommandeController extends BaseController
{
    private Session $session;

    public function __construct(Engine $app, ?SimplePdo $db, Session $session)
    {
        parent::__construct($app, $db);
        $this->session = $session;
    }

    public function index(): void
    {
        $page = (int) ($this->app->request()->query['page'] ?? 1);
        if ($page < 1) {
            $page = 1;
        }
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        // Compter le total pour la pagination
        $total = (int) $this->db->fetchField(
            "SELECT COUNT(*) FROM Commande "
        );
        $totalPages = (int) ceil($total / $perPage);
        if ($totalPages < 1) {
            $totalPages = 1;
        }

        // Récupérer la page demandée
        $commandes = $this->db->fetchAll(
            "SELECT 
            c.id,
            c.utilisateur_id,
            u.nom AS nom_utilisateur,
            c.date_commande,
            c.montant_total,
            c.statut
             FROM Commande c 
             INNER JOIN Utilisateur u ON u.id = c.utilisateur_id
              ORDER BY date_commande DESC LIMIT ? OFFSET ?",
            [$perPage, $offset]
        );


        $this->app->render('commandes/index', [
            'commandes' => $commandes,
            'page' => $page,
            'totalPages' => $totalPages,
        ]);
    }



public function create(): void
{
    
    $clients = $this->db->fetchAll(
        "SELECT id, nom, prenom FROM Utilisateur WHERE role = 'utilisateur' AND actif = 1 ORDER BY nom"
    );
    
    $produits = $this->db->fetchAll(
        "SELECT id, nom, prix, quantite_stock FROM Produit WHERE actif = 1 ORDER BY nom"
    );

    $this->app->render('commandes/create', [
        'clients'  => $clients,
        'produits' => $produits,
        'errors'   => [],
        'old'      => [],
    ]);
}

// Enregistrer la commande + sa première ligne
public function store(): void
{
    $data   = $this->app->request()->data;
    $errors = [];

    // Validation
    if (empty($data['utilisateur_id']) || !is_numeric($data['utilisateur_id'])) {
        $errors['utilisateur_id'] = 'Le client est obligatoire.';
    }
    if (empty($data['produit_id']) || !is_numeric($data['produit_id'])) {
        $errors['produit_id'] = 'Le produit est obligatoire.';
    }
    if (empty($data['quantite']) || !is_numeric($data['quantite']) || (int)$data['quantite'] <= 0) {
        $errors['quantite'] = 'La quantité doit être un entier positif.';
    }

    // Vérifier le stock disponible
    $produit = null;
    if (empty($errors['produit_id'])) {
        $produit = $this->db->fetchRow(
            "SELECT * FROM Produit WHERE id = ? AND actif = 1",
            [$data['produit_id']]
        );
        if (!$produit) {
            $errors['produit_id'] = 'Produit introuvable.';
        } elseif (!empty($data['quantite']) && (int)$data['quantite'] > (int)$produit['quantite_stock']) {
            $errors['quantite'] = 'Stock insuffisant (disponible : ' . $produit['quantite_stock'] . ').';
        }
    }

    if ($errors) {
        $clients  = $this->db->fetchAll("SELECT id, nom, prenom FROM Utilisateur WHERE role = 'utilisateur' AND actif = 1 ORDER BY nom");
        $produits = $this->db->fetchAll("SELECT id, nom, prix, quantite_stock FROM Produit WHERE actif = 1 ORDER BY nom");
        $this->app->render('commandes/create', [
            'clients'  => $clients,
            'produits' => $produits,
            'errors'   => $errors,
            'old'      => $data,
        ]);
        return;
    }

    // Transaction : créer la commande + la ligne + mettre à jour le stock
    $quantite   = (int)$data['quantite'];
    $prixUni    = (int)$produit['prix'];
    $sousTotal  = $quantite * $prixUni;

    
try {
    $commandeId = $this->db->transaction(function ($db) use ($data, $produit, $quantite, $prixUni, $sousTotal) {
        // 1. Commande
        $db->runQuery(
            "INSERT INTO Commande (utilisateur_id, date_commande, montant_total, statut)
             VALUES (?, datetime('now'), ?, 'en_attente')",
            [$data['utilisateur_id'], $sousTotal]
        );
        $commandeId = (int)$db->lastInsertId();

        // 2. Ligne de commande
        $db->runQuery(
            "INSERT INTO LigneCommande (commande_id, produit_id, quantite, prix_unitaire, sous_total)
             VALUES (?, ?, ?, ?, ?)",
            [$commandeId, $produit['id'], $quantite, $prixUni, $sousTotal]
        );

        // 3. Mise à jour du stock
        $db->runQuery(
            "UPDATE Produit SET quantite_stock = quantite_stock - ? WHERE id = ?",
            [$quantite, $produit['id']]
        );

        // 4. Mouvement de stock (traçabilité)
        $userId = $this->session->get('user_id') ?? 1;
        $db->runQuery(
            "INSERT INTO MouvementStock (produit_id, utilisateur_id, type_mouvement, quantite, motif, date_mouvement)
             VALUES (?, ?, 'sortie', ?, ?, datetime('now'))",
            [$produit['id'], $userId, $quantite, "Commande #$commandeId"]
        );

        return $commandeId;
    });
} catch (\Throwable $e) {
    $errors['global'] = 'Erreur lors de la création de la commande : ' . $e->getMessage();
    $clients  = $this->db->fetchAll("SELECT id, nom, prenom FROM Utilisateur WHERE role = 'utilisateur' AND actif = 1 ORDER BY nom");
    $produits = $this->db->fetchAll("SELECT id, nom, prix, quantite_stock FROM Produit WHERE actif = 1 ORDER BY nom");
    $this->app->render('commandes/create', [
        'clients'  => $clients,
        'produits' => $produits,
        'errors'   => $errors,
        'old'      => $data,
    ]);
    return;
}

$this->app->redirect('/commandes');
}

    public function show(string $id): void
    {
        // 1. Récupérer la commande
        $commande = $this->db->fetchRow(
            "SELECT * FROM Commande WHERE id = ?",
            [$id]
        );

        if (!$commande) {
            $this->app->notFound();
            return;
        }

        // 2. Récupérer les lignes de commande et les produits associés
        $lignes = $this->db->fetchAll(
            "SELECT
            lc.id,
            lc.produit_id,
            p.nom AS nom_produit,
            p.reference AS reference_produit,
            lc.quantite,
            lc.prix_unitaire,
            lc.sous_total
        FROM LigneCommande lc
        INNER JOIN Produit p ON p.id = lc.produit_id
        WHERE lc.commande_id = ?
        ORDER BY lc.id ASC",
            [$id]
        );

        $role = $this->session->get('user_role');
        $canCancel = in_array($role, ['gestionnaire', 'administrateur'], true)
            && $commande['statut'] === 'en_attente';
        $csrfToken = $this->session->get('csrf_token');
        if (!is_string($csrfToken) || $csrfToken === '') {
            $csrfToken = bin2hex(random_bytes(32));
            $this->session->set('csrf_token', $csrfToken);
        }

        // 3. Afficher les détails
        $this->app->render('commandes/show', [
            'commande' => $commande,
            'lignes' => $lignes,
            'canCancel' => $canCancel,
            'csrfToken' => $csrfToken,
        ]);
    }

    /** Annule une commande en attente depuis l'espace de gestion. */
    public function cancelByManager(string $id): void
    {
        $role = $this->session->get('user_role');
        if (!in_array($role, ['gestionnaire', 'administrateur'], true)) {
            $this->app->redirect('/');
            return;
        }

        $data = $this->app->request()->data;
        $submittedToken = $data['csrf_token'] ?? null;
        $sessionToken = $this->session->get('csrf_token');
        if (
            !is_string($submittedToken)
            || !is_string($sessionToken)
            || !hash_equals($sessionToken, $submittedToken)
        ) {
            $this->app->redirect('/commandes/' . rawurlencode($id));
            return;
        }

        $this->db->runQuery(
            "UPDATE Commande SET statut = ? WHERE id = ? AND statut = 'en_attente'",
            ['annulee', $id]
        );

        $this->app->redirect('/commandes/' . rawurlencode($id));
    }

    public function commandeByUser(): void
    {
        $userId = $this->session->get('user_id');

        if (!is_int($userId) || $userId <= 0) {
            $this->app->redirect('/');
            return;
        }

        $commandes = $this->db->fetchAll(
            "SELECT
                c.id,
                c.utilisateur_id,
                u.nom AS nom_utilisateur,
                u.prenom AS prenom_utilisateur,
                c.date_commande,
                c.montant_total,
                c.statut
            FROM Commande c
            INNER JOIN Utilisateur u ON u.id = c.utilisateur_id
            WHERE c.utilisateur_id = ?
            ORDER BY c.date_commande DESC",
            [$userId]
        );

        $this->app->render('accueil/commandes', [
            'commandes' => $commandes
        ]);
    }

    public function showForUser(string $id): void
    {
        $userId = $this->session->get('user_id');

        if (!is_int($userId) || $userId <= 0) {
            $this->app->redirect('/');
            return;
        }

        $commande = $this->db->fetchRow(
            "SELECT * FROM Commande WHERE id = ? AND utilisateur_id = ?",
            [$id, $userId]
        );

        if (!$commande) {
            $this->app->notFound();
            return;
        }

        $lignes = $this->db->fetchAll(
            "SELECT
                lc.id,
                lc.produit_id,
                p.nom AS nom_produit,
                p.reference AS reference_produit,
                lc.quantite,
                lc.prix_unitaire,
                lc.sous_total
            FROM LigneCommande lc
            INNER JOIN Produit p ON p.id = lc.produit_id
            WHERE lc.commande_id = ?
            ORDER BY lc.id ASC",
            [$id]
        );

        $this->app->render('accueil/show', [
            'commande' => $commande,
            'lignes' => $lignes,
        ]);
    } 


    /**
     * Vérifie que la commande appartient au client
     * et qu'elle est encore modifiable.
     */
    private function getCommandeModifiable(string $id, int $userId): ?array
    {
        $commande = $this->db->fetchRow(
            "SELECT * FROM Commande
             WHERE id = ? AND utilisateur_id = ? AND statut = 'en_attente'",
            [$id, $userId]
        );

        return $commande ?: null;
    }

    /**
     * Vérifie l'identité du client connecté.
     */
    private function getUserId(): ?int
    {
        $userId = $this->session->get('user_id');

        return (is_int($userId) && $userId > 0) ? $userId : null;
    }

    /**
     * Formulaire de modification d'une commande.
     */
    public function editForUser(string $id): void
    {
        $userId = $this->getUserId();

        if ($userId === null) {
            $this->app->redirect('/');
            return;
        }

        $commande = $this->getCommandeModifiable($id, $userId);

        if (!$commande) {
            $this->app->notFound();
            return;
        }

        $lignes = $this->db->fetchAll(
            "SELECT lc.*, p.nom AS nom_produit,
                    p.reference AS reference_produit,
                    p.quantite_stock
             FROM LigneCommande lc
             INNER JOIN Produit p ON p.id = lc.produit_id
             WHERE lc.commande_id = ?
             ORDER BY lc.id ASC",
            [$id]
        );

        $produits = $this->db->fetchAll(
            "SELECT id, nom, reference, prix, quantite_stock
             FROM Produit
             WHERE actif = 1
             ORDER BY nom"
        );

        $this->app->render('accueil/modifier-commande', [
            'commande' => $commande,
            'lignes' => $lignes,
            'produits' => $produits
        ]);
    }

<<<<<<< HEAD
    /**
     * Modifier les quantités des produits.
     *
     * Formulaire attendu : quantites[ID_LIGNE] = quantité
     */
    public function updateForUser(string $id): void
    {
        $userId = $this->getUserId();

        if ($userId === null) {
            $this->app->redirect('/');
            return;
        }

        $commande = $this->getCommandeModifiable($id, $userId);

        if (!$commande) {
            $this->app->notFound();
            return;
        }

        $data = $this->app->request()->data;
        $quantites = $data['quantites'] ?? [];

        if (!is_array($quantites)) {
            $this->app->redirect('/accueil/mes-commandes/' . $id . '/modifier');
            return;
        }

        // Vérifier toutes les quantités avant de modifier les lignes.
        $modifications = [];

        foreach ($quantites as $ligneId => $quantite) {
            $ligneId = filter_var($ligneId, FILTER_VALIDATE_INT);
            $quantite = filter_var($quantite, FILTER_VALIDATE_INT);

            if (!$ligneId || !$quantite || $quantite < 1) {
                $this->app->redirect('/accueil/mes-commandes/' . $id . '/modifier');
                return;
            }

            $ligne = $this->db->fetchRow(
                "SELECT lc.id, lc.prix_unitaire, p.quantite_stock
                 FROM LigneCommande lc
                 INNER JOIN Produit p ON p.id = lc.produit_id
                 WHERE lc.id = ? AND lc.commande_id = ?",
                [$ligneId, $id]
            );

            if (!$ligne || $quantite > (int) $ligne['quantite_stock']) {
                $this->app->redirect('/accueil/mes-commandes/' . $id . '/modifier');
                return;
            }

            $modifications[] = [
                'id' => $ligneId,
                'quantite' => $quantite,
                'prix' => (int) $ligne['prix_unitaire']
            ];
        }

        foreach ($modifications as $modification) {
            $this->db->runQuery(
                "UPDATE LigneCommande
                 SET quantite = ?, sous_total = ?
                 WHERE id = ? AND commande_id = ?",
                [
                    $modification['quantite'],
                    $modification['quantite'] * $modification['prix'],
                    $modification['id'],
                    $id
                ]
            );
        }

        $this->app->redirect('/accueil/mes-commandes/' . $id);
    }

    /**
     * Ajouter un produit à une commande.
     */
    public function addProductForUser(string $id): void
    {
        $userId = $this->getUserId();

        if ($userId === null) {
            $this->app->redirect('/');
            return;
        }

        $commande = $this->getCommandeModifiable($id, $userId);

        if (!$commande) {
            $this->app->notFound();
            return;
        }

        $data = $this->app->request()->data;

        $produitId = filter_var(
            $data['produit_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $quantite = filter_var(
            $data['quantite'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$produitId || !$quantite || $quantite < 1) {
            $this->app->redirect('/accueil/mes-commandes/' . $id . '/modifier');
            return;
        }

        $produit = $this->db->fetchRow(
            "SELECT id, prix, quantite_stock
             FROM Produit
             WHERE id = ? AND actif = 1",
            [$produitId]
        );

        if (!$produit || $quantite > (int) $produit['quantite_stock']) {
            $this->app->redirect('/accueil/mes-commandes/' . $id . '/modifier');
            return;
        }

        $ligneExistante = $this->db->fetchRow(
            "SELECT id, quantite
             FROM LigneCommande
             WHERE commande_id = ? AND produit_id = ?",
            [$id, $produitId]
        );

        if ($ligneExistante) {
            $nouvelleQuantite = (int) $ligneExistante['quantite'] + $quantite;

            if ($nouvelleQuantite > (int) $produit['quantite_stock']) {
                $this->app->redirect('/accueil/mes-commandes/' . $id . '/modifier');
                return;
            }

            // Conserver le prix unitaire déjà enregistré.
            $ligne = $this->db->fetchRow(
                "SELECT prix_unitaire FROM LigneCommande WHERE id = ?",
                [$ligneExistante['id']]
            );

            $prix = (int) $ligne['prix_unitaire'];

            $this->db->runQuery(
                "UPDATE LigneCommande
                 SET quantite = ?, sous_total = ?
                 WHERE id = ? AND commande_id = ?",
                [
                    $nouvelleQuantite,
                    $nouvelleQuantite * $prix,
                    $ligneExistante['id'],
                    $id
                ]
            );
        } else {
            $prix = (int) $produit['prix'];

            $this->db->runQuery(
                "INSERT INTO LigneCommande
                    (commande_id, produit_id, quantite, prix_unitaire, sous_total)
                 VALUES (?, ?, ?, ?, ?)",
                [
                    $id,
                    $produitId,
                    $quantite,
                    $prix,
                    $quantite * $prix
                ]
            );
        }

        $this->app->redirect('/accueil/mes-commandes/' . $id);
    }

    /**
     * Supprimer une ligne de commande.
     */
    public function deleteLineForUser(string $id, string $ligneId): void
    {
        $userId = $this->getUserId();

        if ($userId === null) {
            $this->app->redirect('/');
            return;
        }

        $commande = $this->getCommandeModifiable($id, $userId);

        if (!$commande) {
            $this->app->notFound();
            return;
        }

        $this->db->runQuery(
            "DELETE FROM LigneCommande
             WHERE id = ? AND commande_id = ?",
            [$ligneId, $id]
        );

        $this->app->redirect('/accueil/mes-commandes/' . $id);
    }

    /**
     * Annuler une commande en attente.
     */
    public function cancelForUser(string $id): void
    {
        $userId = $this->getUserId();

        if ($userId === null) {
            $this->app->redirect('/');
            return;
        }

        $this->db->runQuery(
            "UPDATE Commande
             SET statut = 'annulee'
             WHERE id = ?
               AND utilisateur_id = ?
               AND statut = 'en_attente'",
            [$id, $userId]
        );

        $this->app->redirect('/accueil/mes-commandes');
    }

=======
    
>>>>>>> formulaires
}


