
<?php
/** @var bool $success */
/** @var string $message */
?>
<head>
    <link rel="stylesheet" href="/css/verification.css">
</head>
<div class="verification-page">
    <div class="verification-card">
        <div class="verification-icon">
            <?= $success ? '✓' : '!' ?>
        </div>

        <h1>
            <?= $success ? 'Adresse vérifiée !' : 'Vérification impossible' ?>
        </h1>

        <p>
            <?= htmlspecialchars($message) ?>
        </p>

        <a href="/" class="btn-verification">
            Aller à la connexion
        </a>
    </div>
</div>
