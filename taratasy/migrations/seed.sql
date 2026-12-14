-- =====================================================
-- TARATASY - DONNEES DE DEMONSTRATION (final)
-- Mot de passe pour tous les comptes : password123
-- =====================================================
PRAGMA foreign_keys = ON;


-- 1. UTILISATEURS
INSERT OR IGNORE INTO Utilisateur (nom, prenom, email, mot_de_passe, telephone, role, date_creation, actif) VALUES
('Rakoto',  'Andry', 'admin@taratasy.mg',    '$2y$10$cHT3CKhS5Tvq5.ceGHgDau6v7vsbBXXUCcsmNZAEQ.kDPYLmTOmK6', '0340000001', 'administrateur', '2026-01-05 08:00:00', 1),
('Rabe',    'Soa',   'gestion1@taratasy.mg', '$2y$10$cHT3CKhS5Tvq5.ceGHgDau6v7vsbBXXUCcsmNZAEQ.kDPYLmTOmK6', '0340000002', 'gestionnaire',   '2026-01-05 08:10:00', 1),
('Razafy',  'Hery',  'gestion2@taratasy.mg', '$2y$10$cHT3CKhS5Tvq5.ceGHgDau6v7vsbBXXUCcsmNZAEQ.kDPYLmTOmK6', '0340000003', 'gestionnaire',   '2026-01-05 08:20:00', 1),
('Randria', 'Miora', 'miora@example.mg',     '$2y$10$cHT3CKhS5Tvq5.ceGHgDau6v7vsbBXXUCcsmNZAEQ.kDPYLmTOmK6', '0340000010', 'utilisateur',    '2026-02-01 09:00:00', 1),
('Rasoa',   'Feno',  'feno@example.mg',      '$2y$10$cHT3CKhS5Tvq5.ceGHgDau6v7vsbBXXUCcsmNZAEQ.kDPYLmTOmK6', '0340000011', 'utilisateur',    '2026-02-10 10:30:00', 1),
('Rakoto',  'Tiana', 'tiana@example.mg',     '$2y$10$cHT3CKhS5Tvq5.ceGHgDau6v7vsbBXXUCcsmNZAEQ.kDPYLmTOmK6', '0340000012', 'utilisateur',    '2026-03-03 14:15:00', 1),
('Andria',  'Lova',  'lova@example.mg',      '$2y$10$cHT3CKhS5Tvq5.ceGHgDau6v7vsbBXXUCcsmNZAEQ.kDPYLmTOmK6', '0340000013', 'utilisateur',    '2026-03-20 16:45:00', 0);

-- 2. CATEGORIES
INSERT OR IGNORE INTO Categorie (nom, description, actif) VALUES
('Ecriture',              'Stylos, crayons, feutres et marqueurs',            1),
('Papier',                'Cahiers, ramettes, blocs-notes et feuilles',       1),
('Classement',            'Chemises, classeurs, pochettes et boites archive', 1),
('Fournitures scolaires', 'Trousse, regle, compas, colle, ciseaux',           1),
('Bureau',                'Agenda, calculatrice, accessoires de bureau',      1),
('Ancienne gamme',        'Produits retires du catalogue',                     0);

-- 3. PRODUITS
INSERT OR IGNORE INTO Produit (categorie_id, nom, description, reference, prix, quantite_stock, seuil_alerte, image, actif) VALUES
(1, 'Stylo bille bleu',        'Stylo bille encre bleue 0.7mm',        'STY-BLEU-001',  1500, 120, 20, NULL, 1),
(1, 'Stylo bille rouge',       'Stylo bille encre rouge 0.7mm',       'STY-ROUGE-001', 1500,  80, 20, NULL, 1),
(1, 'Crayon HB',               'Crayon graphite HB',                  'CRA-HB-001',     800, 200, 30, NULL, 1),
(1, 'Marqueur permanent noir', 'Marqueur permanent pointe fine',      'MAR-NOIR-001',  3500,  45, 10, NULL, 1),
(2, 'Cahier 96 pages',         'Cahier grand format 96 pages seyes',  'CAH-96-001',    2500, 150, 25, NULL, 1),
(2, 'Ramette A4 500 feuilles', 'Papier A4 80g blanche',               'RAM-A4-001',   18000,  30, 10, NULL, 1),
(2, 'Bloc-notes A5',           'Bloc-notes 100 feuilles quadrillees', 'BLO-A5-001',    3000,  60, 15, NULL, 1),
(3, 'Chemise cartonnee',       'Chemise a sangle format A4',          'CHE-A4-001',     900, 180, 30, NULL, 1),
(3, 'Classeur levier A4',      'Classeur levier dos 8cm',             'CLA-A4-001',    6500,  40, 10, NULL, 1),
(3, 'Pochettes plastiques',    'Lot de 10 pochettes perforees',       'POC-10-001',    2000,  90, 20, NULL, 1),
(4, 'Regle 30cm',              'Regle plate en plastique 30cm',       'REG-30-001',    1200,  75, 15, NULL, 1),
(4, 'Compas metal',            'Compas de precision avec mine',       'COM-MET-001',   4500,  25, 10, NULL, 1),
(4, 'Colle en stick 21g',      'Baton de colle 21g non toxique',      'COL-21-001',    1800,  10, 15, NULL, 1),
(5, 'Agenda 2026',             'Agenda journalier 2026',              'AGE-2026-001', 12000,  20,  5, NULL, 1),
(5, 'Calculatrice simple',     'Calculatrice 8 chiffres',             'CAL-8-001',     9000,  12,  5, NULL, 1),
(6, 'Ancien modele stylo',     'Produit retire du catalogue',         'STY-OLD-001',   1000,   0,  5, NULL, 0);

-- 4. COMMANDES
-- commande 1 : 2x1500 + 1x2500 + 1x900 + 1x1200 + 1x1800 = 9400
-- commande 2 : 1x18000 = 18000
-- commande 3 : 2x1500 + 1x3500 + 1x900 = 7400
-- commande 4 : 1x12000 = 12000
-- commande 5 : 1x4500 = 4500
INSERT OR IGNORE INTO Commande (utilisateur_id, date_commande, montant_total, statut) VALUES
(4, '2026-03-01 10:15:00',  9400, 'terminee'),
(4, '2026-03-15 14:30:00', 18000, 'validee'),
(5, '2026-03-18 09:05:00',  7400, 'en_preparation'),
(5, '2026-03-22 16:40:00', 12000, 'en_attente'),
(6, '2026-03-25 11:20:00',  4500, 'annulee');

-- 5. LIGNES DE COMMANDE (sous_total = quantite * prix_unitaire)
INSERT OR IGNORE INTO LigneCommande (commande_id, produit_id, quantite, prix_unitaire, sous_total) VALUES
-- commande 1 (9400)
(1,  1, 2,  1500,  3000),
(1,  5, 1,  2500,  2500),
(1,  8, 1,   900,   900),
(1, 11, 1,  1200,  1200),
(1, 13, 1,  1800,  1800),
-- commande 2 (18000)
(2,  6, 1, 18000, 18000),
-- commande 3 (7400)
(3,  2, 2,  1500,  3000),
(3,  4, 1,  3500,  3500),
(3,  8, 1,   900,   900),
-- commande 4 (12000)
(4, 14, 1, 12000, 12000),
-- commande 5 (4500)
(5, 12, 1,  4500,  4500);

-- 6. MOUVEMENTS DE STOCK
-- On trace les entrees initiales et les sorties liees aux commandes terminees/validees.
INSERT OR IGNORE INTO MouvementStock (produit_id, utilisateur_id, type_mouvement, quantite, motif, date_mouvement) VALUES
-- Entrees initiales (gestionnaire 2)
( 1, 2, 'entree', 120, 'Stock initial', '2026-01-10 09:00:00'),
( 2, 2, 'entree',  80, 'Stock initial', '2026-01-10 09:00:00'),
( 3, 2, 'entree', 200, 'Stock initial', '2026-01-10 09:00:00'),
( 4, 2, 'entree',  45, 'Stock initial', '2026-01-10 09:00:00'),
( 5, 2, 'entree', 150, 'Stock initial', '2026-01-10 09:00:00'),
( 6, 2, 'entree',  30, 'Stock initial', '2026-01-10 09:00:00'),
( 7, 2, 'entree',  60, 'Stock initial', '2026-01-10 09:00:00'),
( 8, 2, 'entree', 180, 'Stock initial', '2026-01-10 09:00:00'),
( 9, 2, 'entree',  40, 'Stock initial', '2026-01-10 09:00:00'),
(10, 2, 'entree',  90, 'Stock initial', '2026-01-10 09:00:00'),
(11, 2, 'entree',  75, 'Stock initial', '2026-01-10 09:00:00'),
(12, 2, 'entree',  25, 'Stock initial', '2026-01-10 09:00:00'),
(13, 2, 'entree',  10, 'Stock initial', '2026-01-10 09:00:00'),
(14, 2, 'entree',  20, 'Stock initial', '2026-01-10 09:00:00'),
(15, 2, 'entree',  12, 'Stock initial', '2026-01-10 09:00:00'),
-- Sorties liees aux commandes (commande 1 terminee, commande 2 validee, commande 3 en preparation)
( 1, 3, 'sortie', 2, 'Commande 1', '2026-03-01 10:15:00'),
( 5, 3, 'sortie', 1, 'Commande 1', '2026-03-01 10:15:00'),
( 8, 3, 'sortie', 1, 'Commande 1', '2026-03-01 10:15:00'),
(11, 3, 'sortie', 1, 'Commande 1', '2026-03-01 10:15:00'),
(13, 3, 'sortie', 1, 'Commande 1', '2026-03-01 10:15:00'),
( 6, 3, 'sortie', 1, 'Commande 2', '2026-03-15 14:30:00'),
( 2, 3, 'sortie', 2, 'Commande 3', '2026-03-18 09:05:00'),
( 4, 3, 'sortie', 1, 'Commande 3', '2026-03-18 09:05:00'),
( 8, 3, 'sortie', 1, 'Commande 3', '2026-03-18 09:05:00'),
-- Reapprovisionnement (exemple)
(13, 2, 'entree', 20, 'Reapprovisionnement colle', '2026-03-20 08:00:00');
