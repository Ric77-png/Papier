<?php

declare(strict_types=1);

namespace App\Controller;

class ChiffreAffairesController extends BaseController
{


    public function index(): void
    {
        $statuts = "('validee', 'en_preparation', 'terminee')";

        $query = $this->app->request()->query->getData();

        $periode = $query['periode'] ?? 'mois';
        $dateDebut = $query['date_debut'] ?? '';
        $dateFin = $query['date_fin'] ?? '';

        $periodesAutorisees = ['jour', 'mois', 'annee', 'tout', 'personnalisee'];

        if (!in_array($periode, $periodesAutorisees, true)) {
            $periode = 'mois';
        }

        $conditions = ["statut IN $statuts"];
        $params = [];

        switch ($periode) {
            case 'jour':
                $conditions[] = "date(date_commande, '+3 hours') = date('now', '+3 hours')";
                $format = '%H:00';
                $ordre = '%Y-%m-%d %H';
                break;

            case 'mois':
                $conditions[] = "strftime('%Y-%m', date_commande, '+3 hours') = strftime('%Y-%m', 'now', '+3 hours')";
                $format = '%d/%m/%Y';
                $ordre = '%Y-%m-%d';
                break;

            case 'annee':
                $conditions[] = "strftime('%Y', date_commande, '+3 hours') = strftime('%Y', 'now', '+3 hours')";
                $format = '%m/%Y';
                $ordre = '%Y-%m';
                break;

            case 'tout':
                $format = '%Y';
                $ordre = '%Y';
                break;

            case 'personnalisee':
                $format = '%d/%m/%Y';
                $ordre = '%Y-%m-%d';

                if (
                    preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateDebut)
                    && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFin)
                    && $dateDebut <= $dateFin
                ) {
                    $conditions[] = "date(date_commande, '+3 hours') BETWEEN date(?) AND date(?)";
                    $params = [$dateDebut, $dateFin];
                } else {
                    $dateDebut = '';
                    $dateFin = '';
                }
                break;
        }

        $where = implode(' AND ', $conditions);

        $total = $this->db->fetchField(
            "SELECT COALESCE(SUM(montant_total), 0)
         FROM Commande
         WHERE $where",
            $params
        );

        $commandes = $this->db->fetchAll(
            "SELECT c.id, c.date_commande, c.montant_total, c.statut,
                u.nom, u.prenom
         FROM Commande c
         INNER JOIN Utilisateur u ON u.id = c.utilisateur_id
         WHERE $where
         ORDER BY c.date_commande DESC
         LIMIT 50",
            $params
        );

        // Données du graphique
        $evolution = $this->db->fetchAll(
            "SELECT
            strftime('$format', date_commande, '+3 hours') AS libelle,
            strftime('$ordre', date_commande, '+3 hours') AS tri,
            SUM(montant_total) AS montant
         FROM Commande
         WHERE $where
         GROUP BY tri, libelle
         ORDER BY tri ASC",
            $params
        );

        $this->app->render('dashboard/chiffre-affaires', [
            'total' => (int) $total,
            'commandes' => $commandes,
            'periode' => $periode,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'evolution' => $evolution,
            'nonce' => (string) $this->app->get('csp_nonce'),
        ]);
    }


}
