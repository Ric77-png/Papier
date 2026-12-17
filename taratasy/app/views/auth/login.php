<?php
$errors = $errors ?? [];
$old = $old ?? [];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FFF9D9">
    <title>Connexion - iTaratasy</title>
    <link rel="stylesheet" href="/css/auth.css">
</head>

<body class="auth-page">

    <main class="auth-container">

        <section class="auth-card">

            <a href="/" class="brand">
                <img src="/images/itaratasy.webp" alt="iTaratasy - Commandez malin" class="brand-logo">
            </a>

            <div class="auth-heading">
                <h1>Bon retour !</h1>
                <p>Connectez-vous à votre espace.</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="/" method="POST" class="auth-form">

                <div class="form-group">
                    <label for="email">Adresse e-mail</label>
                    <input type="email" id="email" name="email" placeholder="exemple@email.com"
                        value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" autocomplete="email"
                        required>
                </div>

                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="Votre mot de passe"
                        autocomplete="current-password" required>
                </div>

                <button type="submit" class="btn-primary">
                    Se connecter <span>→</span>
                </button>

            </form>

            <div class="auth-footer">
                <p>Pas encore de compte ?</p>
                <a href="/register">Créer un compte</a>
                <a href="/mot-de-passe-oublie" >Mot de passe oublié ?</a>
            </div>

            <div class="auth-footer">
                <p>Vous n'avez pas encore vérifié votre adresse email ?</p>
                <a href="/verification-email/renvoyer">Renvoyer le lien de vérification</a>
            </div>
               


        </section>

        <p class="auth-bottom-text">
            ✦ Votre espace, tout simplement.
        </p>

    </main>

</body>

</html>