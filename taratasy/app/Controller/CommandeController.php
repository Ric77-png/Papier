<?php

declare(strict_types=1);

namespace App\Controller;

use flight\Engine;
use flight\database\SimplePdo;
use flight\Session;
use App\Utils\ListQuery;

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
        $query = $this->app->request()->query->getData();
        $q = ListQuery::text($query, 'q');
        $status = ListQuery::text($query, 'status', 20);
        $validStatuses = ['en_attente', 'validee', 'en_preparation', 'terminee', 'annulee'];
        if ($status !== '' && !in_array($status, $validStatuses, true)) {
            $status = '';
        }
        $dateFrom = ListQuery::date(ListQuery::text($query, 'date_from', 10));
        $dateTo = ListQuery::date(ListQuery::text($query, 'date_to', 10));
        $categoryId = ListQuery::text($query, 'category', 12);
        if ($categoryId !== '' && !ctype_digit($categoryId)) {
            $categoryId = '';
        }
        $sortColumns = [
            'id' => 'c.id',
            'client' => 'u.nom',
            'date' => 'c.date_commande',
            'montant' => 'c.montant_total',
            'statut' => 'c.statut',
        ];
        [$sort, $direction, $orderBy] = ListQuery::sort($query, $sortColumns, 'date', 'desc');
        $where = ['1 = 1'];
        $params = [];
        if ($q !== '') {
            $where[] = '(u.nom LIKE ? OR u.prenom LIKE ? OR u.email LIKE ? OR CAST(c.id AS TEXT) LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like, $like);
        }
        if ($status !== '') {
            $where[] = 'c.statut = ?';
            $params[] = $status;
        }
        if ($dateFrom !== '') {
            $where[] = 'date(c.date_commande) >= date(?)';
            $params[] = $dateFrom;
        }
        if ($dateTo !== '') {
            $where[] = 'date(c.date_commande) <= date(?)';
            $params[] = $dateTo;
        }
        if ($categoryId !== '') {
            $where[] = 'EXISTS (SELECT 1 FROM LigneCommande lc JOIN Produit p ON p.id = lc.produit_id WHERE lc.commande_id = c.id AND p.categorie_id = ?)';
            $params[] = $categoryId;
        }
        $whereSql = implode(' AND ', $where);

        $page = (int) ($query['page'] ?? 1);
        if ($page < 1) {
            $page = 1;
        }
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        // Compter le total pour la pagination
        $total = (int) $this->db->fetchField(
            "SELECT COUNT(*) FROM Commande c INNER JOIN Utilisateur u ON u.id = c.utilisateur_id WHERE {$whereSql}",
            $params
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
             WHERE {$whereSql}
              ORDER BY {$orderBy}, c.id DESC LIMIT ? OFFSET ?",
            array_merge($params, [$perPage, $offset])
        );
        $categories = $this->db->fetchAll('SELECT id, nom FROM Categorie WHERE actif = 1 ORDER BY nom');
        $queryParams = [
            'q' => $q,
            'status' => $status,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'category' => $categoryId,
            'sort' => $sort,
            'direction' => $direction,
        ];
        $pagination = [
            'previous' => $page > 1 ? ListQuery::url('/commandes', array_merge($queryParams, ['page' => $page - 1])) : null,
            'next' => $page < $totalPages ? ListQuery::url('/commandes', array_merge($queryParams, ['page' => $page + 1])) : null,
        ];

        $this->app->render('commandes/index', [
            'commandes' => $commandes,
            'page' => $page,
            'totalPages' => $totalPages,
            'categories' => $categories,
            'filters' => ['q' => $q, 'status' => $status, 'date_from' => $dateFrom, 'date_to' => $dateTo, 'category' => $categoryId],
            'sort' => $sort,
            'direction' => $direction,
            'sortLinks' => ListQuery::sortLinks('/commandes', $queryParams, $sortColumns, $sort, $direction),
            'pagination' => $pagination,
            'resetUrl' => '/commandes',
        ]);
    }




    public function create(): void
    {
        $clients = $this->db->fetchAll(
            "SELECT id, nom, prenom
         FROM Utilisateur
         WHERE role = 'utilisateur' AND actif = 1
         ORDER BY nom"
        );

        $produits = $this->db->fetchAll(
            "SELECT id, nom, prix, quantite_stock
         FROM Produit
         WHERE actif = 1
         ORDER BY nom"
        );

        $this->app->render('commandes/create', [
            'clients' => $clients,
            'produits' => $produits,
            'errors' => [],
            'old' => [],
        ]);
    }

    // Enregistrer la commande + sa première ligne
    public function store(): void
    {
        $data = $this->app->request()->data;
        $errors = [];

        // 1. Validation du client
        if (empty($data['utilisateur_id']) || !is_numeric($data['utilisateur_id'])) {
            $errors['utilisateur_id'] = 'Le client est obligatoire.';
        }

        // 2. Validation du produit
        if (empty($data['produit_id']) || !is_numeric($data['produit_id'])) {
            $errors['produit_id'] = 'Le produit est obligatoire.';
        }

        // 3. Validation de la quantité
        if (
            empty($data['quantite'])
            || !is_numeric($data['quantite'])
            || (int) $data['quantite'] <= 0
        ) {
            $errors['quantite'] = 'La quantité doit être un entier positif.';
        }

        // 4. Validation de la date de livraison prévue
        if (empty($data['date_livraison_prevue'])) {
            $errors['date_livraison_prevue'] = 'La date de livraison prévue est obligatoire.';
        } else {
            $dateLivraison = \DateTime::createFromFormat(
                'Y-m-d\TH:i',
                $data['date_livraison_prevue']
            );

            if (
                !$dateLivraison
                || $dateLivraison->format('Y-m-d\TH:i') !== $data['date_livraison_prevue']
            ) {
                $errors['date_livraison_prevue'] = 'La date de livraison est invalide.';
            } elseif ($dateLivraison <= new \DateTime()) {
                $errors['date_livraison_prevue'] = 'La date de livraison doit être dans le futur.';
            }
        }

        // 5. Vérifier le stock disponible
        $produit = null;

        if (empty($errors['produit_id'])) {
            $produit = $this->db->fetchRow(
                "SELECT * FROM Produit WHERE id = ? AND actif = 1",
                [$data['produit_id']]
            );

            if (!$produit) {
                $errors['produit_id'] = 'Produit introuvable.';
            } elseif (
                !empty($data['quantite'])
                && (int) $data['quantite'] > (int) $produit['quantite_stock']
            ) {
                $errors['quantite'] = 'Stock insuffisant (disponible : ' . $produit['quantite_stock'] . ').';
            }
        }

        // 6. En cas d'erreur, réafficher le formulaire
        if ($errors) {
            $clients = $this->db->fetchAll(
                "SELECT id, nom, prenom
             FROM Utilisateur
             WHERE role = 'utilisateur' AND actif = 1
             ORDER BY nom"
            );

            $produits = $this->db->fetchAll(
                "SELECT id, nom, prix, quantite_stock
             FROM Produit
             WHERE actif = 1
             ORDER BY nom"
            );

            $this->app->render('commandes/create', [
                'clients' => $clients,
                'produits' => $produits,
                'errors' => $errors,
                'old' => $data,
            ]);

            return;
        }

        // 7. Préparer les données
        $quantite = (int) $data['quantite'];
        $prixUni = (int) $produit['prix'];
        $sousTotal = $quantite * $prixUni;

        $dateLivraisonFormatee = str_replace(
            'T',
            ' ',
            $data['date_livraison_prevue']
        ) . ':00';

        try {
            // 8. Transaction : commande + ligne + stock
            $commandeId = $this->db->transaction(
                function ($db) use ($data, $produit, $quantite, $prixUni, $sousTotal, $dateLivraisonFormatee) {
                    // Créer la commande
                    $db->runQuery(
                        "INSERT INTO Commande (
                        utilisateur_id,
                        date_commande,
                        montant_total,
                        statut,
                        date_livraison_prevue
                    )
                    VALUES (?, datetime('now'), ?, 'en_attente', ?)",
                        [
                            $data['utilisateur_id'],
                            $sousTotal,
                            $dateLivraisonFormatee
                        ]
                    );

                    $commandeId = (int) $db->lastInsertId();

                    // Enregistrer le statut initial dans l'historique
                    $acteurId = $this->getUserId();

                    $db->runQuery(
                        "INSERT INTO HistoriqueStatutCommande
                        (commande_id, ancien_statut, nouveau_statut, utilisateur_id)
                     VALUES (?, NULL, 'en_attente', ?)",
                        [$commandeId, $acteurId]
                    );

                    // Créer la ligne de commande
                    $db->runQuery(
                        "INSERT INTO LigneCommande (
                        commande_id,
                        produit_id,
                        quantite,
                        prix_unitaire,
                        sous_total
                    )
                    VALUES (?, ?, ?, ?, ?)",
                        [
                            $commandeId,
                            $produit['id'],
                            $quantite,
                            $prixUni,
                            $sousTotal
                        ]
                    );

                    // Mettre à jour le stock
                    $db->runQuery(
                        "UPDATE Produit
                     SET quantite_stock = quantite_stock - ?
                     WHERE id = ?",
                        [$quantite, $produit['id']]
                    );

                    // Enregistrer le mouvement de stock
                    $userId = $this->session->get('user_id') ?? 1;

                    $db->runQuery(
                        "INSERT INTO MouvementStock (
                        produit_id,
                        utilisateur_id,
                        type_mouvement,
                        quantite,
                        motif,
                        date_mouvement
                    )
                    VALUES (?, ?, 'sortie', ?, ?, datetime('now'))",
                        [
                            $produit['id'],
                            $userId,
                            $quantite,
                            "Commande #$commandeId"
                        ]
                    );

                    return $commandeId;
                }
            );
        } catch (\Throwable $e) {
            $errors['global'] = 'Erreur lors de la création de la commande : ' . $e->getMessage();

            $clients = $this->db->fetchAll(
                "SELECT id, nom, prenom
             FROM Utilisateur
             WHERE role = 'utilisateur' AND actif = 1
             ORDER BY nom"
            );

            $produits = $this->db->fetchAll(
                "SELECT id, nom, prix, quantite_stock
             FROM Produit
             WHERE actif = 1
             ORDER BY nom"
            );

            $this->app->render('commandes/create', [
                'clients' => $clients,
                'produits' => $produits,
                'errors' => $errors,
                'old' => $data,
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

        $this->changerStatutAvecHistorique(
            (int) $id,
            'annulee',
            $this->getUserId(),
            'en_attente'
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
        // Vérifier si l'adresse email est confirmée
        $emailVerified = $this->db->fetchField(
            "SELECT email_verified_at
     FROM Utilisateur
     WHERE id = ?",
            [$userId]
        );

        if ($emailVerified === null) {
            $this->app->render('accueil/verification-requise', [
                'nonce' => (string) $this->app->get('csp_nonce'),
            ]);
            return;
        }

        $query = $this->app->request()->query->getData();
        $q = ListQuery::text($query, 'q');
        $status = ListQuery::text($query, 'status', 20);
        $validStatuses = ['en_attente', 'validee', 'en_preparation', 'terminee', 'annulee'];
        if ($status !== '' && !in_array($status, $validStatuses, true)) {
            $status = '';
        }
        $dateFrom = ListQuery::date(ListQuery::text($query, 'date_from', 10));
        $dateTo = ListQuery::date(ListQuery::text($query, 'date_to', 10));
        $sortColumns = [
            'id' => 'c.id',
            'date' => 'c.date_commande',
            'montant' => 'c.montant_total',
            'statut' => 'c.statut',
        ];
        [$sort, $direction, $orderBy] = ListQuery::sort($query, $sortColumns, 'date', 'desc');
        $where = ['c.utilisateur_id = ?'];
        $params = [$userId];
        if ($q !== '') {
            $where[] = '(CAST(c.id AS TEXT) LIKE ? OR c.statut LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like);
        }
        if ($status !== '') {
            $where[] = 'c.statut = ?';
            $params[] = $status;
        }
        if ($dateFrom !== '') {
            $where[] = 'date(c.date_commande) >= date(?)';
            $params[] = $dateFrom;
        }
        if ($dateTo !== '') {
            $where[] = 'date(c.date_commande) <= date(?)';
            $params[] = $dateTo;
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
            WHERE " . implode(' AND ', $where) . "
            ORDER BY {$orderBy}, c.id DESC",
            $params
        );
        $queryParams = ['q' => $q, 'status' => $status, 'date_from' => $dateFrom, 'date_to' => $dateTo, 'sort' => $sort, 'direction' => $direction];

        $this->app->render('accueil/commandes', [
            'commandes' => $commandes,
            'filters' => ['q' => $q, 'status' => $status, 'date_from' => $dateFrom, 'date_to' => $dateTo],
            'sort' => $sort,
            'direction' => $direction,
            'sortLinks' => ListQuery::sortLinks('/accueil/mes-commandes', $queryParams, $sortColumns, $sort, $direction),
            'resetUrl' => '/accueil/mes-commandes',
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
     * Modifie le statut d'une commande et enregistre son historique.
     */
    private function changerStatutAvecHistorique(
        int $commandeId,
        string $nouveauStatut,
        ?int $utilisateurId,
        ?string $statutAttendu = null
    ): bool {
        return $this->db->transaction(
            function ($db) use ($commandeId, $nouveauStatut, $utilisateurId, $statutAttendu): bool {
                $commande = $db->fetchRow(
                    "SELECT statut FROM Commande WHERE id = ?",
                    [$commandeId]
                );

                if (!$commande) {
                    return false;
                }

                $ancienStatut = (string) $commande['statut'];

                // Vérifier le statut attendu, si nécessaire
                if (
                    $statutAttendu !== null
                    && $ancienStatut !== $statutAttendu
                ) {
                    return false;
                }

                // Ne pas enregistrer un changement inexistant
                if ($ancienStatut === $nouveauStatut) {
                    return false;
                }

                $db->runQuery(
                    "UPDATE Commande SET statut = ? WHERE id = ?",
                    [$nouveauStatut, $commandeId]
                );

                $db->runQuery(
                    "INSERT INTO HistoriqueStatutCommande
                    (commande_id, ancien_statut, nouveau_statut, utilisateur_id)
                 VALUES (?, ?, ?, ?)",
                    [
                        $commandeId,
                        $ancienStatut,
                        $nouveauStatut,
                        $utilisateurId
                    ]
                );

                return true;
            }
        );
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

        // Vérifier que la commande appartient bien au client
// et enregistrer son annulation.
        $commande = $this->db->fetchRow(
            "SELECT id FROM Commande
     WHERE id = ?
       AND utilisateur_id = ?
       AND statut = 'en_attente'",
            [$id, $userId]
        );

        if ($commande) {
            $this->changerStatutAvecHistorique(
                (int) $id,
                'annulee',
                $userId,
                'en_attente'
            );
        }

        $this->app->redirect('/accueil/mes-commandes');
    }



    public function changerStatut(string $id): void
    {
        $role = $this->session->get('user_role');

        if (!in_array($role, ['administrateur', 'gestionnaire'], true)) {
            $this->app->redirect('/');
            return;
        }

        $data = $this->app->request()->data;

        // Vérification CSRF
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

        // Transitions autorisées
        $transitions = [
            'en_attente' => ['validee', 'annulee'],
            'validee' => ['en_preparation', 'annulee'],
            'en_preparation' => ['terminee'],
            'terminee' => [],
            'annulee' => [],
        ];

        $nouveauStatut = trim($data['statut'] ?? '');

        $commande = $this->db->fetchRow(
            "SELECT statut FROM Commande WHERE id = ?",
            [$id]
        );

        if (!$commande) {
            $this->app->redirect('/commandes');
            return;
        }

        $ancienStatut = $commande['statut'];

        if (
            !in_array(
                $nouveauStatut,
                $transitions[$ancienStatut] ?? [],
                true
            )
        ) {
            $this->app->redirect('/commandes/' . rawurlencode($id));
            return;
        }

        $this->changerStatutAvecHistorique(
            (int) $id,
            $nouveauStatut,
            $this->getUserId(),
            $ancienStatut
        );

        $this->app->redirect('/commandes/' . rawurlencode($id));
    }




    public function historiqueStatuts(): void
    {
        $role = $this->session->get('user_role');

        if (!in_array($role, ['administrateur', 'gestionnaire'], true)) {
            $this->app->redirect('/');
            return;
        }

        $statuts = [
            'en_attente',
            'validee',
            'en_preparation',
            'terminee',
            'annulee'
        ];

        $query = $this->app->request()->query->getData();

        $filtres = [
            'statut' => trim($query['statut'] ?? ''),
            'commande' => trim($query['commande'] ?? ''),
            'utilisateur' => trim($query['utilisateur'] ?? ''),
            'date_debut' => trim($query['date_debut'] ?? ''),
            'date_fin' => trim($query['date_fin'] ?? ''),
        ];

        $conditions = [];
        $params = [];

        if (in_array($filtres['statut'], $statuts, true)) {
            $conditions[] = 'h.nouveau_statut = ?';
            $params[] = $filtres['statut'];
        }

        if ($filtres['commande'] !== '' && ctype_digit($filtres['commande'])) {
            $conditions[] = 'h.commande_id = ?';
            $params[] = (int) $filtres['commande'];
        }

        if ($filtres['utilisateur'] !== '') {
            $conditions[] = "(
            u.nom LIKE ?
            OR u.prenom LIKE ?
            OR (u.prenom || ' ' || u.nom) LIKE ?
        )";

            $recherche = '%' . $filtres['utilisateur'] . '%';
            array_push($params, $recherche, $recherche, $recherche);
        }

        if (
            $filtres['date_debut'] !== ''
            && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filtres['date_debut'])
        ) {
            $conditions[] = 'date(h.date_changement) >= date(?)';
            $params[] = $filtres['date_debut'];
        }

        if (
            $filtres['date_fin'] !== ''
            && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filtres['date_fin'])
        ) {
            $conditions[] = 'date(h.date_changement) <= date(?)';
            $params[] = $filtres['date_fin'];
        }

        $sql = "
        SELECT
            h.id,
            h.commande_id,
            h.ancien_statut,
            h.nouveau_statut,
            h.date_changement,
            COALESCE(
                u.prenom || ' ' || u.nom,
                'Utilisateur supprimé'
            ) AS utilisateur
        FROM HistoriqueStatutCommande h
        LEFT JOIN Utilisateur u
            ON u.id = h.utilisateur_id
    ";

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY h.date_changement DESC, h.id DESC';

        $historique = $this->db->fetchAll($sql, $params);

        $this->app->render('commandes/historique', [
            'historique' => $historique,
            'filtres' => $filtres,
            'statuts' => $statuts,
            'nonce' => (string) $this->app->get('csp_nonce'),
        ]);
    }



}


