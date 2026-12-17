<?php $errors = $errors ?? []; ?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FFF9D9">
    <title>Nouveau mot de passe - iTaratasy</title>
    <link rel="stylesheet" href="/css/auth.css">
</head>

<body class="auth-page">
    <main class="auth-container">
        <section class="auth-card auth-recovery-card">
            <a href="/" class="brand" aria-label="Retour à l'accueil iTaratasy">
                <img src="/images/itaratasy.webp" alt="iTaratasy - Commandez malin" class="brand-logo">
            </a>

            <div class="auth-heading">
                <h1>Nouveau mot de passe</h1>
                <p>Choisissez un nouveau mot de passe pour sécuriser votre compte.</p>
            </div>

            <?php if (isset($errors['global'])): ?>
                <div class="alert alert-error" role="alert">
                    <?= htmlspecialchars($errors['global'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if (empty($errors['global'])): ?>
                <form method="POST" action="/reinitialiser" class="auth-form">
                    <input type="hidden" name="token" value="<?= htmlspecialchars((string) ($token ?? ''), ENT_QUOTES, 'UTF-8') ?>">

                    <div class="form-group">
                        <label for="mot_de_passe">Nouveau mot de passe</label>
                        <input type="password" id="mot_de_passe" name="mot_de_passe"
                            placeholder="6 caractères minimum" autocomplete="new-password" required>
                        <?php if (isset($errors['mot_de_passe'])): ?>
                            <span class="auth-field-error"><?= htmlspecialchars($errors['mot_de_passe'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="confirmation">Confirmer le mot de passe</label>
                        <input type="password" id="confirmation" name="confirmation"
                            placeholder="Saisissez-le à nouveau" autocomplete="new-password" required>
                        <?php if (isset($errors['confirmation'])): ?>
                            <span class="auth-field-error"><?= htmlspecialchars($errors['confirmation'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                    </div>

                    <button class="btn-primary" type="submit">Enregistrer le nouveau mot de passe <span>→</span></button>
                </form>
            <?php endif; ?>

            <div class="auth-footer">
                <?php if (!empty($errors['global'])): ?>
                    <a href="/mot-de-passe-oublie">Demander un nouveau lien</a>
                <?php else: ?>
                    <a href="/">Retour à la connexion</a>
                <?php endif; ?>
            </div>
        </section>

        <p class="auth-bottom-text">✦ Votre espace, tout simplement.</p>
    </main>
</body>

</html>