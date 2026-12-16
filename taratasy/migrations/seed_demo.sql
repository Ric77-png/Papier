
-- =========================================
-- 1. CREATION DE 20 CLIENTS
-- =========================================

WITH RECURSIVE n(x) AS (
    SELECT 1
    UNION ALL
    SELECT x + 1 FROM n WHERE x < 20
)
INSERT OR IGNORE INTO Utilisateur (
    nom, prenom, email, mot_de_passe,
    telephone, role, date_creation, actif
)
SELECT
    printf('Demo%02d', x),
    printf('Client%02d', x),
    printf('client%02d@demo.taratasy.mg', x),
    '$2y$10$cHT3CKhS5Tvq5.ceGHgDau6v7vsbBXXUCcsmNZAEQ.kDPYLmTOmK6',
    printf('034100%04d', x),
    'utilisateur',
    '2026-01-01 08:00:00',
    1
FROM n;


-- =========================================
-- 2. CREATION DE 60 COMMANDES
-- Sans doublons lors des réexécutions
-- =========================================

WITH RECURSIVE n(x) AS (
    SELECT 1
    UNION ALL
    SELECT x + 1 FROM n WHERE x < 60
),
commandes_demo AS (
    SELECT
        u.id AS utilisateur_id,
        datetime(
            '2026-01-01',
            printf('+%d months', (n.x - 1) / 5),
            printf('+%d days', ((n.x - 1) % 5) * 3),
            '+10 hours'
        ) AS date_commande,
        CASE n.x % 5
            WHEN 1 THEN 'en_attente'
            WHEN 2 THEN 'annulee'
            WHEN 3 THEN 'terminee'
            WHEN 4 THEN 'validee'
            ELSE 'en_preparation'
        END AS statut
    FROM n
    JOIN Utilisateur u
        ON u.email = printf(
            'client%02d@demo.taratasy.mg',
            ((n.x - 1) % 20) + 1
        )
)
INSERT INTO Commande (
    utilisateur_id, date_commande, montant_total, statut
)
SELECT
    d.utilisateur_id,
    d.date_commande,
    0,
    d.statut
FROM commandes_demo d
WHERE NOT EXISTS (
    SELECT 1
    FROM Commande c
    WHERE c.utilisateur_id = d.utilisateur_id
      AND c.date_commande = d.date_commande
);


-- =========================================
-- 3. CREATION DES LIGNES DE COMMANDE
-- 3 produits par commande
-- Sans doublons
-- =========================================

WITH RECURSIVE numeros(n) AS (
    SELECT 0
    UNION ALL
    SELECT n + 1 FROM numeros WHERE n < 2
),
produits AS (
    SELECT
        id,
        prix,
        ROW_NUMBER() OVER (ORDER BY id) - 1 AS position
    FROM Produit
    WHERE actif = 1
),
commandes AS (
    SELECT
        c.id,
        ROW_NUMBER() OVER (ORDER BY c.id) AS numero
    FROM Commande c
    JOIN Utilisateur u ON u.id = c.utilisateur_id
    WHERE u.email LIKE 'client%@demo.taratasy.mg'
),
lignes_a_creer AS (
    SELECT
        c.id AS commande_id,
        p.id AS produit_id,
        1 + ((c.numero + n.n) % 3) AS quantite,
        p.prix AS prix_unitaire
    FROM commandes c
    CROSS JOIN numeros n
    JOIN produits p
        ON p.position = (
            (c.numero + n.n * 4) % (SELECT COUNT(*) FROM produits)
        )
)
INSERT INTO LigneCommande (
    commande_id, produit_id, quantite, prix_unitaire, sous_total
)
SELECT
    l.commande_id,
    l.produit_id,
    l.quantite,
    l.prix_unitaire,
    l.prix_unitaire * l.quantite
FROM lignes_a_creer l
WHERE NOT EXISTS (
    SELECT 1
    FROM LigneCommande lc
    WHERE lc.commande_id = l.commande_id
      AND lc.produit_id = l.produit_id
);


-- =========================================
-- 4. VERIFICATION
-- =========================================

SELECT COUNT(*) AS clients_demo
FROM Utilisateur
WHERE email LIKE 'client%@demo.taratasy.mg';

SELECT COUNT(*) AS commandes_demo
FROM Commande c
JOIN Utilisateur u ON u.id = c.utilisateur_id
WHERE u.email LIKE 'client%@demo.taratasy.mg';

SELECT statut,
       COUNT(*) AS nombre,
       SUM(montant_total) AS chiffre_affaires
FROM Commande c
JOIN Utilisateur u ON u.id = c.utilisateur_id
WHERE u.email LIKE 'client%@demo.taratasy.mg'
GROUP BY statut;
