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
    <title>Inscription - iTaratasy</title>
    <link rel="stylesheet" href="/css/auth.css">
    <script src="/js/auth.js" nonce="<?= htmlspecialchars($nonce ?? '', ENT_QUOTES, 'UTF-8') ?>" defer></script>
</head>

<body class="auth-page">

    <main class="auth-container">

        <section class="auth-card">

            <a href="/" class="brand">
                <img src="/images/itaratasy.webp" alt="iTaratasy - Commandez malin" class="brand-logo">
            </a>

            <div class="auth-heading">
                <h1>Bienvenue !</h1>
                <p>Créez votre compte en quelques instants.</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="/register" method="POST" class="auth-form">

                <div class="form-row">

                    <div class="form-group">
                        <label for="nom">Nom</label>
                        <input type="text" id="nom" name="nom" placeholder="Votre nom"
                            value="<?= htmlspecialchars($old['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            autocomplete="family-name" required>
                    </div>

                    <div class="form-group">
                        <label for="prenom">Prénom</label>
                        <input type="text" id="prenom" name="prenom" placeholder="Votre prénom"
                            value="<?= htmlspecialchars($old['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            autocomplete="given-name" required>
                    </div>

                </div>

                <div class="form-group">
                    <label for="email">Adresse e-mail</label>
                    <input type="email" id="email" name="email" placeholder="exemple@email.com"
                        value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" autocomplete="email"
                        required>
                </div>

                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>

                    <div class="password-wrapper">
                        <input type="password" id="mot_de_passe" name="mot_de_passe"
                            placeholder="Choisissez un mot de passe" autocomplete="new-password" required>

                        <button type="button" class="toggle-password" data-target="mot_de_passe"
                            aria-label="Afficher le mot de passe" aria-pressed="false">
                            <svg class="eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-primary">
                    Créer mon compte <span>→</span>
                </button>

            </form>

            <div class="auth-footer">
                <p>Déjà inscrit ?</p>
                <a href="/">Se connecter</a>
            </div>

        </section>

        <p class="auth-bottom-text">
            ✦ Heureux de vous accueillir chez Taratasy.
        </p>

    </main>

</body>

</html>