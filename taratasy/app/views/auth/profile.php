
<h1>Mon profil</h1>

<?php
$urlRetour = match ($user_role ?? '') {
    'administrateur' => '/admin/tableau-de-bord',
    'gestionnaire' => '/clients',
    'utilisateur' => '/accueil',
    default => '/'
};
?>

<a href="<?= htmlspecialchars($urlRetour, ENT_QUOTES, 'UTF-8') ?>">
    ← Retour
</a>


<?php if (!empty($errors)): ?>
    <div class="erreurs">
        <?php foreach ($errors as $error): ?>
            <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="/profil">

    <div>
        <label for="nom">Nom :</label>
        <input
            type="text"
            id="nom"
            name="nom"
            value="<?= htmlspecialchars(
                (string) ($old['nom'] ?? $user['nom']),
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
            required
        >
    </div>

    <div>
        <label for="prenom">Prénom :</label>
        <input
            type="text"
            id="prenom"
            name="prenom"
            value="<?= htmlspecialchars(
                (string) ($old['prenom'] ?? $user['prenom']),
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
            required
        >
    </div>

    <div>
        <label for="email">Adresse e-mail :</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?= htmlspecialchars(
                (string) ($old['email'] ?? $user['email']),
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
            required
        >
    </div>

    <button type="submit">Enregistrer les modifications</button>

</form>

<hr>

<h2>Changer mon mot de passe</h2>

<?php if (!empty($passwordErrors)): ?>
    <div class="erreurs">
        <?php foreach ($passwordErrors as $error): ?>
            <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (!empty($passwordSuccess)): ?>
    <p class="succes">
        <?= htmlspecialchars($passwordSuccess, ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endif; ?>

<form method="POST" action="/profil/mot-de-passe">

    <div>
        <label for="ancien_mot_de_passe">Ancien mot de passe :</label>
        <input
            type="password"
            id="ancien_mot_de_passe"
            name="ancien_mot_de_passe"
            required
        >
    </div>

    <div>
        <label for="nouveau_mot_de_passe">Nouveau mot de passe :</label>
        <input
            type="password"
            id="nouveau_mot_de_passe"
            name="nouveau_mot_de_passe"
            minlength="6"
            required
        >
    </div>

    <div>
        <label for="confirmation_mot_de_passe">
            Confirmer le nouveau mot de passe :
        </label>
        <input
            type="password"
            id="confirmation_mot_de_passe"
            name="confirmation_mot_de_passe"
            minlength="6"
            required
        >
    </div>

    <button type="submit">Modifier mon mot de passe</button>

</form>
