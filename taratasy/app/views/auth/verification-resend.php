<?php
/** @var array<string, string> $errors */
/** @var array<string, string> $old */
?>
<head>
    <link rel="stylesheet" href="/css/verification.css">
</head>

<div class="verification-page">
    <div class="verification-card">
        <div class="verification-icon">✉️</div>

        <h1>Renvoyer le lien</h1>

        <p>
            Vous n'avez pas reçu votre lien de vérification
            ou celui-ci a expiré ?
        </p>

        <p>
            Saisissez votre adresse email pour générer
            un nouveau lien de vérification.
        </p>

        <form action="/verification-email/renvoyer" method="POST">
            <div class="form-group">
                <label for="email">Adresse email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="exemple@email.com"
                    required
                >

                <?php if (!empty($errors['email'])): ?>
                    <small class="error-message">
                        <?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?>
                    </small>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-verification">
                Générer un nouveau lien
            </button>
        </form>

        <p class="verification-note">
            Le nouveau lien sera valable pendant 30 minutes.
        </p>

        <a href="/">Retour à la connexion</a>
    </div>
</div>