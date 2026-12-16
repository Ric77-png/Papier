<?php
$urlRetour = match ($user_role ?? '') {
    'administrateur' => '/admin/tableau-de-bord',
    'gestionnaire' => '/clients',
    'utilisateur' => '/accueil',
    default => '/'
};

$nom = (string) ($old['nom'] ?? $user['nom']);
$prenom = (string) ($old['prenom'] ?? $user['prenom']);
$email = (string) ($old['email'] ?? $user['email']);
?>

<link rel="stylesheet" href="/css/profile.css">

<div class="profile-page">

    <!-- En-tête -->
    <header class="profile-header">
        <div>
            <span class="profile-eyebrow">MON ESPACE PERSONNEL</span>
            <h1>Mon profil</h1>
            <p>Gérez vos informations personnelles et votre sécurité.</p>
        </div>

        <a class="profile-back" href="<?= htmlspecialchars($urlRetour, ENT_QUOTES, 'UTF-8') ?>">
            ← Retour
        </a>
    </header>

    <!-- Notification de modification du profil -->
    <?php if (!empty($profileSuccess)): ?>
        <div class="profile-notice profile-notice-success">
            <span>✓</span>
            <div>
                <?= htmlspecialchars($profileSuccess, ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($profileError)): ?>
        <div class="profile-notice profile-notice-error">
            <span>!</span>
            <div>
                <?= htmlspecialchars($profileError, ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>
    <?php endif; ?>


    <?php if (!empty($emailChangeLink)): ?>
        <div class="profile-notice profile-notice-success">
            <span>✉</span>
            <div>
                <strong>Confirmation de votre nouvelle adresse</strong>
                <p>
                    Votre ancienne adresse est toujours utilisée.
                    Cliquez sur le lien ci-dessous pour confirmer la nouvelle.
                    Le lien expire après 30 minutes.
                </p>
                <a href="<?= htmlspecialchars($emailChangeLink, ENT_QUOTES, 'UTF-8') ?>">
                    Confirmer ma nouvelle adresse email
                </a>
            </div>
        </div>
    <?php endif; ?>


    <!-- Erreurs de validation du profil -->
    <?php if (!empty($errors)): ?>
        <div class="profile-notice profile-notice-error">
            <span>!</span>
            <div>
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Informations personnelles -->
    <section class="profile-card">

        <div class="profile-card-heading">
            <span class="profile-icon">✎</span>
            <div>
                <h2>Informations personnelles</h2>
                <p>Modifiez les informations de votre compte.</p>
            </div>
        </div>

        <form method="POST" action="/profil" class="profile-form">

            <div class="profile-fields">

                <div class="profile-field">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>"
                        required>
                </div>

                <div class="profile-field">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom"
                        value="<?= htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div class="profile-field profile-field-full">
                    <label for="email">Adresse e-mail</label>
                    <input type="email" id="email" name="email"
                        value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>


                <?php if (!empty($user['pending_email'])): ?>
                    <p class="profile-pending-email">
                        Nouvelle adresse en attente de confirmation :
                        <strong>
                            <?= htmlspecialchars($user['pending_email'], ENT_QUOTES, 'UTF-8') ?>
                        </strong>
                    </p>
                <?php endif; ?>


            </div>

            <div class="profile-form-footer">
                <button type="submit" class="profile-button">
                    Enregistrer les modifications
                </button>
            </div>

        </form>
    </section>

    <!-- Notification du mot de passe -->
    <?php if (!empty($passwordSuccess)): ?>
        <div class="profile-notice profile-notice-success">
            <span>✓</span>
            <div>
                <?= htmlspecialchars($passwordSuccess, ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($passwordErrors)): ?>
        <div class="profile-notice profile-notice-error">
            <span>!</span>
            <div>
                <?php foreach ($passwordErrors as $error): ?>
                    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Changement du mot de passe -->
    <section class="profile-card profile-password-card">

        <div class="profile-card-heading">
            <span class="profile-icon profile-icon-lock">🔒</span>
            <div>
                <h2>Changer mon mot de passe</h2>
                <p>Protégez votre compte avec un nouveau mot de passe.</p>
            </div>
        </div>

        <form method="POST" action="/profil/mot-de-passe" class="profile-form">

            <div class="profile-fields">

                <div class="profile-field profile-field-full">
                    <label for="ancien_mot_de_passe">
                        Ancien mot de passe
                    </label>
                    <input type="password" id="ancien_mot_de_passe" name="ancien_mot_de_passe"
                        autocomplete="current-password" required>
                </div>

                <div class="profile-field">
                    <label for="nouveau_mot_de_passe">
                        Nouveau mot de passe
                    </label>
                    <input type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" minlength="6"
                        autocomplete="new-password" required>
                </div>

                <div class="profile-field">
                    <label for="confirmation_mot_de_passe">
                        Confirmer le mot de passe
                    </label>
                    <input type="password" id="confirmation_mot_de_passe" name="confirmation_mot_de_passe" minlength="6"
                        autocomplete="new-password" required>
                </div>

            </div>

            <div class="profile-form-footer">
                <button type="submit" class="profile-button profile-button-secondary">
                    Modifier mon mot de passe
                </button>
            </div>

        </form>
    </section>

    <footer class="profile-footer">
        <span>✿</span> Votre espace personnel Taratasy
    </footer>

</div>