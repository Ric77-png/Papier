
CREATE TABLE EmailVerificationToken (
    id INTEGER PRIMARY KEY AUTOINCREMENT,

    user_id INTEGER NOT NULL UNIQUE,

    token_hash TEXT NOT NULL UNIQUE,

    expires_at TEXT NOT NULL,

    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES Utilisateur(id)
        ON DELETE CASCADE
);

CREATE INDEX idx_email_verification_expires
ON EmailVerificationToken(expires_at);
