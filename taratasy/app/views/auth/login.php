

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Taratasy</title>
</head>
<body>

    <h1>Connexion</h1>

    <?php foreach ($errors as $error): ?>
        <p style="color:red">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <form action="/" method="POST">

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

        <button type="submit">Se connecter</button>

    </form>

    <p>
        Pas encore de compte ?
        <a href="/register">Créer un compte</a>
    </p>

</body>
</html>
