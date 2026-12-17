<?php

declare(strict_types=1);

namespace App\Controller;

class DashboardController extends BaseController
{

    public function index(): void
    {
        // Récupérer les commandes du jour
        $commandes = $this->db->fetchAll(
            "SELECT
            c.id,
            c.date_commande,
            c.montant_total,
            c.statut,
            u.nom AS nom_client,
            u.prenom AS prenom_client
         FROM Commande c
         INNER JOIN Utilisateur u ON u.id = c.utilisateur_id
         WHERE date(c.date_commande, '+3 hours') = date('now', '+3 hours')
         ORDER BY c.date_commande DESC"
        );

        // Compter les commandes en retard
        $commandesEnRetard = (int) $this->db->fetchField(
            "SELECT COUNT(*)
         FROM Commande
         WHERE date_livraison_prevue IS NOT NULL
           AND datetime(date_livraison_prevue) < datetime('now', '+3 hours')
           AND statut NOT IN ('terminee', 'annulee')"
        );

        $this->app->render('dashboard/admin', [
            'commandes' => $commandes,
            'commandesEnRetard' => $commandesEnRetard
        ]);
    }



    public function commandesEnAttente(): void
    {
        $commandes = $this->db->fetchAll(
            "SELECT c.id, c.date_commande, c.montant_total, c.statut,
                u.nom, u.prenom
         FROM Commande c
         INNER JOIN Utilisateur u ON u.id = c.utilisateur_id
         WHERE c.statut = 'en_attente'
         ORDER BY c.date_commande DESC"
        );

        $this->app->render('dashboard/commandes-en-attente', [
            'commandes' => $commandes
        ]);
    }


    public function evolutionCA(): void
    {
        $statuts = "('validee', 'en_preparation', 'terminee')";

        $donnees = $this->db->fetchAll(
            "SELECT
            strftime('%Y-%m', date_commande, '+3 hours') AS periode,
            SUM(montant_total) AS chiffre_affaires
         FROM Commande
         WHERE statut IN $statuts
         GROUP BY periode
         ORDER BY periode ASC"
        );

        $this->app->render('dashboard/evolution-ca', [
            'donnees' => $donnees
        ]);
    }


    public function commandesEnRetard(): void
    {
        $commandes = $this->db->fetchAll(
            "SELECT
            c.id,
            c.date_commande,
            c.date_livraison_prevue,
            c.montant_total,
            c.statut,
            u.nom,
            u.prenom
         FROM Commande c
         INNER JOIN Utilisateur u ON u.id = c.utilisateur_id
         WHERE c.date_livraison_prevue IS NOT NULL
           AND datetime(c.date_livraison_prevue) < datetime('now', '+3 hours')
           AND c.statut NOT IN ('terminee', 'annulee')
         ORDER BY c.date_livraison_prevue ASC"
        );

        $this->app->render('dashboard/commandes-en-retard', [
            'commandes' => $commandes
        ]);
    }



}
