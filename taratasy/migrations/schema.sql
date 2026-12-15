
-- =====================================================
-- TARATASY - SCHEMA DE LA BASE DE DONNEES
-- =====================================================

PRAGMA foreign_keys = ON;


-- =====================================================
-- 1. TABLE UTILISATEUR
-- =====================================================

CREATE TABLE IF NOT EXISTS Utilisateur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE COLLATE NOCASE,
    mot_de_passe TEXT NOT NULL,
    telephone TEXT,
    role TEXT NOT NULL
        CHECK (role IN ('utilisateur', 'gestionnaire', 'administrateur')),
    date_creation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actif INTEGER NOT NULL DEFAULT 1
        CHECK (actif IN (0, 1))
);

-- =====================================================
-- 2. TABLE CATEGORIE
-- =====================================================

CREATE TABLE IF NOT EXISTS Categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE,
    description TEXT,
    actif INTEGER NOT NULL DEFAULT 1
        CHECK (actif IN (0, 1))
);

-- =====================================================
-- 3. TABLE PRODUIT
-- =====================================================

CREATE TABLE IF NOT EXISTS Produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    categorie_id INTEGER NOT NULL,
    nom TEXT NOT NULL,
    description TEXT,
    reference TEXT UNIQUE,
    prix INTEGER NOT NULL,
    quantite_stock INTEGER NOT NULL DEFAULT 0,
    seuil_alerte INTEGER NOT NULL DEFAULT 5,
    image TEXT,
    actif INTEGER NOT NULL DEFAULT 1
        CHECK (actif IN (0, 1)),
    FOREIGN KEY (categorie_id)
        REFERENCES Categorie(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

-- =====================================================
-- 4. TABLE COMMANDE
-- =====================================================

CREATE TABLE IF NOT EXISTS Commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL,
    date_commande TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    montant_total INTEGER NOT NULL
        CHECK (montant_total >= 0),
    statut TEXT NOT NULL DEFAULT 'en_attente'
        CHECK (
            statut IN (
                'en_attente',
                'validee',
                'en_preparation',
                'terminee',
                'annulee'
            )
        ),

    FOREIGN KEY (utilisateur_id)
        REFERENCES Utilisateur(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

-- =====================================================
-- 5. TABLE LIGNE COMMANDE
-- =====================================================

CREATE TABLE IF NOT EXISTS LigneCommande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    commande_id INTEGER NOT NULL,
    produit_id INTEGER NOT NULL,
    quantite INTEGER NOT NULL
        CHECK (quantite > 0),
    prix_unitaire INTEGER NOT NULL
        CHECK (prix_unitaire >= 0),
    sous_total INTEGER NOT NULL
        CHECK (sous_total >= 0),

    FOREIGN KEY (commande_id)
        REFERENCES Commande(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    FOREIGN KEY (produit_id)
        REFERENCES Produit(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    UNIQUE (commande_id, produit_id),

    CHECK (sous_total = quantite * prix_unitaire)
);

-- =====================================================
-- 6. TABLE MOUVEMENT STOCK
-- =====================================================

CREATE TABLE IF NOT EXISTS MouvementStock (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    produit_id INTEGER NOT NULL,
    utilisateur_id INTEGER NOT NULL,
    type_mouvement TEXT NOT NULL
        CHECK (type_mouvement IN ('entree', 'sortie')),
    quantite INTEGER NOT NULL
        CHECK (quantite > 0),
    motif TEXT,
    date_mouvement TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (produit_id)
        REFERENCES Produit(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    FOREIGN KEY (utilisateur_id)
        REFERENCES Utilisateur(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

-- =====================================================
-- 7. INDEX POUR OPTIMISER LES RECHERCHES
-- =====================================================

CREATE INDEX IF NOT EXISTS idx_produit_categorie
    ON Produit(categorie_id);

CREATE INDEX IF NOT EXISTS idx_commande_utilisateur
    ON Commande(utilisateur_id);

CREATE INDEX IF NOT EXISTS idx_commande_statut
    ON Commande(statut);

CREATE INDEX IF NOT EXISTS idx_ligne_commande
    ON LigneCommande(commande_id);

CREATE INDEX IF NOT EXISTS idx_ligne_produit
    ON LigneCommande(produit_id);

CREATE INDEX IF NOT EXISTS idx_mouvement_produit
    ON MouvementStock(produit_id);

CREATE INDEX IF NOT EXISTS idx_mouvement_utilisateur
    ON MouvementStock(utilisateur_id);

CREATE INDEX IF NOT EXISTS idx_mouvement_date
    ON MouvementStock(date_mouvement);

ALTER TABLE Utilisateur ADD COLUMN deleted_at TEXT DEFAULT NULL;
ALTER TABLE Categorie   ADD COLUMN deleted_at TEXT DEFAULT NULL;
ALTER TABLE Produit     ADD COLUMN deleted_at TEXT DEFAULT NULL;

