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
    <title>Mot de passe oublié - iTaratasy</title>
    <link rel="stylesheet" href="/css/auth.css">
</head>

<body class="auth-page">
    <main class="auth-container">
        <section class="auth-card auth-recovery-card">
            <a href="/" class="brand" aria-label="Retour à l'accueil iTaratasy">
                <img src="/images/itaratasy.webp" alt="iTaratasy - Commandez malin" class="brand-logo">
            </a>

            <div class="auth-heading">
                <h1>Mot de passe oublié ?</h1>
                <p>Indiquez l'adresse e-mail associée à votre compte pour recevoir un lien de réinitialisation.</p>
            </div>

            <?php if (!empty($message)): ?>
                <div class="alert alert-info" role="status">
                    <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if (isset($errors['email'])): ?>
                <div class="alert alert-error" role="alert">
                    <?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/mot-de-passe-oublie" class="auth-form">
                <div class="form-group">
                    <label for="email">Votre adresse e-mail</label>
                    <input type="email" id="email" name="email"
                        value="<?= htmlspecialchars((string) ($old['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="exemple@email.com" autocomplete="email" required>
                </div>
                <button class="btn-primary" type="submit">Envoyer le lien <span>→</span></button>
            </form>

            <div class="auth-footer">
                <a href="/">← Retour à la connexion</a>
            </div>
        </section>

        <p class="auth-bottom-text">✦ Nous vous aiderons à retrouver l'accès à votre espace.</p>
    </main>
</body>

</html>