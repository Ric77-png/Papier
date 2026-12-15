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

        // 3. Afficher les détails
        $this->app->render('commandes/show', [
            'commande' => $commande,
            'lignes' => $lignes
        ]);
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

        $this->app->render('commandes/show', [
            'commande' => $commande,
            'lignes' => $lignes,
            'back_url' => '/accueil/mes-commandes'
        ]);
    }

    
<<<<<<< HEAD

    
=======
>>>>>>> etape2
}

