
ALTER TABLE Utilisateur
ADD COLUMN pending_email TEXT DEFAULT NULL;

CREATE TABLE EmailChangeToken (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL UNIQUE,
    token_hash TEXT NOT NULL UNIQUE,
    new_email TEXT NOT NULL,
    expires_at TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES Utilisateur(id)
        ON DELETE CASCADE
);

CREATE INDEX idx_email_change_expires
ON EmailChangeToken(expires_at);
