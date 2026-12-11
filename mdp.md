php <<'PHP'
<?php

$dbFile = __DIR__ . '/database.sqlite';

if (!file_exists($dbFile)) {
    die("Erreur : database.sqlite introuvable.\n");
}

$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Générer un hash bcrypt valide
$hash = password_hash('password123', PASSWORD_DEFAULT);

// Comptes de démonstration
$emails = [
    'admin@taratasy.mg',
    'gestion1@taratasy.mg',
    'gestion2@taratasy.mg',
    'miora@example.mg',
    'feno@example.mg',
    'tiana@example.mg',
    'lova@example.mg'
];

$placeholders = implode(',', array_fill(0, count($emails), '?'));

$stmt = $pdo->prepare(
    "UPDATE Utilisateur
     SET mot_de_passe = ?
     WHERE email IN ($placeholders)"
);

$stmt->execute(array_merge([$hash], $emails));

echo "Comptes mis à jour : " . $stmt->rowCount() . PHP_EOL;

// Vérification
$check = $pdo->prepare(
    "SELECT COUNT(*) FROM Utilisateur
     WHERE email IN ($placeholders)
     AND mot_de_passe = ?"
);

$check->execute(array_merge($emails, [$hash]));

echo "Hash enregistré : " . $check->fetchColumn() . "/7" . PHP_EOL;
echo "Mot de passe valide : ";
var_dump(password_verify('password123', $hash));

PHP