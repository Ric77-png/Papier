
-- Recalcul des commandes existantes
UPDATE Commande
SET montant_total = (
    SELECT COALESCE(SUM(sous_total), 0)
    FROM LigneCommande
    WHERE LigneCommande.commande_id = Commande.id
);

-- Trigger INSERT
CREATE TRIGGER IF NOT EXISTS recalculer_montant_apres_ajout
AFTER INSERT ON LigneCommande
BEGIN
    UPDATE Commande
    SET montant_total = (
        SELECT COALESCE(SUM(sous_total), 0)
        FROM LigneCommande
        WHERE commande_id = NEW.commande_id
    )
    WHERE id = NEW.commande_id; --
END;

-- Trigger UPDATE
CREATE TRIGGER IF NOT EXISTS recalculer_montant_apres_modification
AFTER UPDATE ON LigneCommande
BEGIN
    UPDATE Commande
    SET montant_total = (
        SELECT COALESCE(SUM(sous_total), 0)
        FROM LigneCommande
        WHERE commande_id = OLD.commande_id
    )
    WHERE id = OLD.commande_id; --

    UPDATE Commande
    SET montant_total = (
        SELECT COALESCE(SUM(sous_total), 0)
        FROM LigneCommande
        WHERE commande_id = NEW.commande_id
    )
    WHERE id = NEW.commande_id; --
END;

-- Trigger DELETE
CREATE TRIGGER IF NOT EXISTS recalculer_montant_apres_suppression
AFTER DELETE ON LigneCommande
BEGIN
    UPDATE Commande
    SET montant_total = (
        SELECT COALESCE(SUM(sous_total), 0)
        FROM LigneCommande
        WHERE commande_id = OLD.commande_id
    )
    WHERE id = OLD.commande_id; --
END;
