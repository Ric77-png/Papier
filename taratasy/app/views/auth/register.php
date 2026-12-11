
<?php
$errors = $errors ?? [];
$old = $old ?? [];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Taratasy</title>
</head>
<body>

    <h1>Créer un compte</h1>

    <?php if (!empty($errors)): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="/register" method="POST">

        <label>Nom</label>
        <input
            type="text"
            name="nom"
            value="<?= htmlspecialchars($old['nom'] ?? '') ?>"
            required
        >

        <label>Prénom</label>
        <input
            type="text"
            name="prenom"
            value="<?= htmlspecialchars($old['prenom'] ?? '') ?>"
            required
        >

        <label>Email</label>
        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($old['email'] ?? '') ?>"
            required
        >

        <label>Mot de passe</label>
        <input
            type="password"
            name="mot_de_passe"
            required
        >

        <label>Confirmer le mot de passe</label>
        <input
            type="password"
            name="confirmation"
            required
        >

        <button type="submit">S'inscrire</button>

    </form>

    <p>Déjà inscrit ? <a href="/">Se connecter</a></p>

</body>
</html>
