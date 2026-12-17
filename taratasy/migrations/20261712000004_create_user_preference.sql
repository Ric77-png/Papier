
-- Table des préférences utilisateur
CREATE TABLE IF NOT EXISTS UserPreference (
    utilisateur_id INTEGER PRIMARY KEY,
    langue TEXT NOT NULL DEFAULT 'fr'
        CHECK (langue IN ('fr', 'mg')),
    notifications_actives INTEGER NOT NULL DEFAULT 1
        CHECK (notifications_actives IN (0, 1)),
    date_modification TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (utilisateur_id)
        REFERENCES Utilisateur(id)
        ON DELETE CASCADE
);

-- Créer les préférences par défaut pour les utilisateurs existants
INSERT INTO UserPreference (
    utilisateur_id,
    langue,
    notifications_actives
)
SELECT
    u.id,
    'fr',
    1
FROM Utilisateur u
WHERE NOT EXISTS (
    SELECT 1
    FROM UserPreference p
    WHERE p.utilisateur_id = u.id
);
