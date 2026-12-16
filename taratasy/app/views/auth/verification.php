<?php
/** @var string $lienVerification */
/** @var string $email */
?>

<head>
    <link rel="stylesheet" href="/css/verification.css">
</head>

<div class="verification-page">
    <div class="verification-card">
        <div class="verification-icon">✉️</div>

        <h1>Vérifiez votre adresse email</h1>

        <p>
            Votre compte a été créé avec succès pour
            <strong><?= htmlspecialchars($email) ?></strong>.
        </p>

        <p>
            Pour activer votre compte, cliquez sur le bouton ci-dessous.
            Ce lien expire après 30 minutes.
        </p>

        <div class="verification-actions">
            <a href="<?= htmlspecialchars($lienVerification, ENT_QUOTES, 'UTF-8') ?>" class="btn-verification">
                Vérifier mon adresse email
            </a>

            <a href="/accueil" class="btn-verification-later">
                Vérifier plus tard
            </a>
        </div>
        <p class="verification-note">
            Aucun email ne sera envoyé. Ce lien est disponible directement ici.
        </p>
    </div>

</div>
</div>