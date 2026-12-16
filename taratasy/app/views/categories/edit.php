<link rel="stylesheet" href="/css/admin-catalog.css">

<main class="admin-catalog-page">
<header class="admin-page-header">
    <div>
        <span class="admin-eyebrow">Administration · Catalogue</span>
        <h1>Modifier la catégorie</h1>
        <p>Mettez à jour les informations de cette catégorie.</p>
    </div>
</header>

<section class="admin-form-card">
<form class="admin-form-grid" method="POST" action="/categories/<?= $category['id'] ?>" onsubmit="return submitForm(this);">
    <div class="admin-field admin-field-full">
        <label for="nom">Nom <span aria-hidden="true">*</span></label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($old['nom'] ?? $category['nom']) ?>">
        <?php if (isset($errors['nom'])): ?><span class="admin-field-error"><?= $errors['nom'] ?></span><?php endif; ?>
    </div>
    <div class="admin-field admin-field-full">
        <label for="description">Description</label>
        <textarea id="description" name="description"><?= htmlspecialchars($old['description'] ?? $category['description'] ?? '') ?></textarea>
    </div>

    <div class="admin-form-actions admin-field-full">
        <a class="admin-button admin-button-secondary" href="/categories">Annuler</a>
        <button class="admin-button" type="submit" id="submit-btn">Enregistrer</button>
    </div>
</form>
</section>

<script nonce="<?= htmlspecialchars($nonce ?? '', ENT_QUOTES, 'UTF-8') ?>">
function submitForm(form) {
    const btn = form.querySelector('#submit-btn');
    btn.disabled = true;
    btn.innerText = 'Enregistrement...';
    setTimeout(function() { form.submit(); }, 1000);
    return false;
}
</script>
</main>