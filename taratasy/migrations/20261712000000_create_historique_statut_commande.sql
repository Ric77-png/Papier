
CREATE TABLE IF NOT EXISTS HistoriqueStatutCommande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,

    commande_id INTEGER NOT NULL,

    ancien_statut TEXT DEFAULT NULL,

    nouveau_statut TEXT NOT NULL,

    utilisateur_id INTEGER DEFAULT NULL,

    date_changement TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (commande_id)
        REFERENCES Commande(id)
        ON DELETE CASCADE,

    FOREIGN KEY (utilisateur_id)
        REFERENCES Utilisateur(id)
        ON DELETE SET NULL
);

CREATE INDEX IF NOT EXISTS idx_historique_commande
ON HistoriqueStatutCommande(commande_id);

CREATE INDEX IF NOT EXISTS idx_historique_utilisateur
ON HistoriqueStatutCommande(utilisateur_id);

CREATE INDEX IF NOT EXISTS idx_historique_date
ON HistoriqueStatutCommande(date_changement);
