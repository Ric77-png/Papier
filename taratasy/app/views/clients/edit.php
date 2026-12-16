<link rel="stylesheet" href="/css/admin-catalog.css">

<main class="admin-catalog-page">
    <header class="admin-page-header">
        <div>
            <span class="admin-eyebrow">Administration · Comptes</span>
            <h1>Modifier le client</h1>
            <p>Mettez à jour les coordonnées de ce compte.</p>
        </div>
    </header>

    <section class="admin-form-card">
        <form class="admin-form-grid" method="POST" action="/clients/<?= $client['id'] ?>" onsubmit="return submitForm(this);">
            <div class="admin-field">
                <label for="nom">Nom <span aria-hidden="true">*</span></label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($old['nom'] ?? $client['nom']) ?>">
                <?php if (isset($errors['nom'])): ?><span class="admin-field-error"><?= $errors['nom'] ?></span><?php endif; ?>
            </div>
            <div class="admin-field">
                <label for="prenom">Prénom <span aria-hidden="true">*</span></label>
                <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($old['prenom'] ?? $client['prenom']) ?>">
                <?php if (isset($errors['prenom'])): ?><span class="admin-field-error"><?= $errors['prenom'] ?></span><?php endif; ?>
            </div>
            <div class="admin-field">
                <label for="email">E-mail <span aria-hidden="true">*</span></label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email'] ?? $client['email']) ?>">
                <?php if (isset($errors['email'])): ?><span class="admin-field-error"><?= $errors['email'] ?></span><?php endif; ?>
            </div>
            <div class="admin-field">
                <label for="telephone">Téléphone</label>
                <input type="text" id="telephone" name="telephone" value="<?= htmlspecialchars($old['telephone'] ?? $client['telephone'] ?? '') ?>">
            </div>
            <div class="admin-field admin-field-full">
                <label for="mot_de_passe">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe">
                <?php if (isset($errors['mot_de_passe'])): ?><span class="admin-field-error"><?= $errors['mot_de_passe'] ?></span><?php endif; ?>
            </div>
            <div class="admin-form-actions admin-field-full">
                <a class="admin-button admin-button-secondary" href="/clients">Annuler</a>
                <button class="admin-button" type="submit" id="submit-btn">Enregistrer</button>
            </div>
        </form>
    </section>

    <script nonce="<?= htmlspecialchars($nonce ?? '', ENT_QUOTES, 'UTF-8') ?>">
    function submitForm(form) {
        const btn = form.querySelector('#submit-btn');
        btn.disabled = true;
        btn.innerText = 'Enregistrement...';
        setTimeout(function() {
            form.submit();
        }, 1000);
        return false;
    }
    </script>
</main>