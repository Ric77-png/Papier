
UPDATE Utilisateur
SET email_verified_at = CURRENT_TIMESTAMP
WHERE email_verified_at IS NULL;
