
-- Commande 1 : en attente, livraison dépassée de 3 jours
INSERT INTO Commande (
    utilisateur_id, date_commande, montant_total, statut, date_livraison_prevue
)
SELECT id, datetime('now'), 25000, 'en_attente',
       datetime('now', '+3 hours', '-3 days')
FROM Utilisateur
WHERE role = 'utilisateur' AND actif = 1
ORDER BY id LIMIT 1;

-- Commande 2 : en préparation, livraison dépassée de 2 jours
INSERT INTO Commande (
    utilisateur_id, date_commande, montant_total, statut, date_livraison_prevue
)
SELECT id, datetime('now'), 45000, 'en_preparation',
       datetime('now', '+3 hours', '-2 days')
FROM Utilisateur
WHERE role = 'utilisateur' AND actif = 1
ORDER BY id LIMIT 1;

-- Commande 3 : validée, livraison dépassée d'une heure
INSERT INTO Commande (
    utilisateur_id, date_commande, montant_total, statut, date_livraison_prevue
)
SELECT id, datetime('now'), 15000, 'validee',
       datetime('now', '+3 hours', '-1 hour')
FROM Utilisateur
WHERE role = 'utilisateur' AND actif = 1
ORDER BY id LIMIT 1;

-- Commande 4 : terminée, livraison dépassée mais commande terminée
INSERT INTO Commande (
    utilisateur_id, date_commande, montant_total, statut, date_livraison_prevue
)
SELECT id, datetime('now'), 30000, 'terminee',
       datetime('now', '+3 hours', '-4 days')
FROM Utilisateur
WHERE role = 'utilisateur' AND actif = 1
ORDER BY id LIMIT 1;

-- Commande 5 : annulée, livraison dépassée mais commande annulée
INSERT INTO Commande (
    utilisateur_id, date_commande, montant_total, statut, date_livraison_prevue
)
SELECT id, datetime('now'), 18000, 'annulee',
       datetime('now', '+3 hours', '-3 days')
FROM Utilisateur
WHERE role = 'utilisateur' AND actif = 1
ORDER BY id LIMIT 1;

-- Commande 6 : en attente, livraison prévue dans 2 jours
INSERT INTO Commande (
    utilisateur_id, date_commande, montant_total, statut, date_livraison_prevue
)
SELECT id, datetime('now'), 55000, 'en_attente',
       datetime('now', '+3 hours', '+2 days')
FROM Utilisateur
WHERE role = 'utilisateur' AND actif = 1
ORDER BY id LIMIT 1;
