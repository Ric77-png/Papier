
CREATE TABLE IF NOT EXISTS AuditLog (
    id INTEGER PRIMARY KEY AUTOINCREMENT,

    utilisateur_id INTEGER DEFAULT NULL,

    action TEXT NOT NULL,

    entite TEXT NOT NULL,

    entite_id INTEGER DEFAULT NULL,

    description TEXT DEFAULT NULL,

    adresse_ip TEXT DEFAULT NULL,

    user_agent TEXT DEFAULT NULL,

    date_action TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (utilisateur_id)
        REFERENCES Utilisateur(id)
        ON DELETE SET NULL
);

CREATE INDEX IF NOT EXISTS idx_audit_utilisateur
ON AuditLog(utilisateur_id);

CREATE INDEX IF NOT EXISTS idx_audit_action
ON AuditLog(action);

CREATE INDEX IF NOT EXISTS idx_audit_entite
ON AuditLog(entite, entite_id);

CREATE INDEX IF NOT EXISTS idx_audit_date
ON AuditLog(date_action);
