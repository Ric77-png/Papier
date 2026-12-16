<link rel="stylesheet" href="/css/admin-catalog.css">

<main class="admin-catalog-page">
<header class="admin-page-header">
    <div>
        <span class="admin-eyebrow">Administration · Catalogue</span>
        <h1>Modifier le produit</h1>
        <p>Mettez à jour le produit, son prix ou son niveau de stock.</p>
    </div>
</header>

<section class="admin-form-card">
<form class="admin-form-grid" method="POST" action="/products/<?= $product['id'] ?>" onsubmit="return submitForm(this);">
    <div class="admin-field">
        <label for="reference">Référence</label>
        <input type="text" id="reference" name="reference" value="<?= htmlspecialchars($old['reference'] ?? $product['reference'] ?? '') ?>">
    </div>
    <div class="admin-field">
        <label for="nom">Nom *</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($old['nom'] ?? $product['nom']) ?>">
        <?php if (isset($errors['nom'])): ?><span class="admin-field-error"><?= $errors['nom'] ?></span><?php endif; ?>
    </div>
    <div class="admin-field admin-field-full">
        <label for="categorie_id">Catégorie *</label>
        <select id="categorie_id" name="categorie_id">
            <option value="">-- Choisir --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= (isset($old['categorie_id']) && $old['categorie_id'] == $cat['id']) || (!isset($old['categorie_id']) && $product['categorie_id'] == $cat['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['categorie_id'])): ?><span class="admin-field-error"><?= $errors['categorie_id'] ?></span><?php endif; ?>
    </div>
    <div class="admin-field">
        <label for="prix">Prix (Ar) *</label>
        <input type="number" id="prix" name="prix" value="<?= htmlspecialchars($old['prix'] ?? $product['prix']) ?>">
        <?php if (isset($errors['prix'])): ?><span class="admin-field-error"><?= $errors['prix'] ?></span><?php endif; ?>
    </div>
    <div class="admin-field">
        <label for="quantite_stock">Quantité en stock *</label>
        <input type="number" id="quantite_stock" name="quantite_stock" value="<?= htmlspecialchars($old['quantite_stock'] ?? $product['quantite_stock']) ?>">
        <?php if (isset($errors['quantite_stock'])): ?><span class="admin-field-error"><?= $errors['quantite_stock'] ?></span><?php endif; ?>
    </div>
    <div class="admin-field">
        <label for="seuil_alerte">Seuil d'alerte</label>
        <input type="number" id="seuil_alerte" name="seuil_alerte" value="<?= htmlspecialchars($old['seuil_alerte'] ?? $product['seuil_alerte']) ?>">
    </div>

    <div class="admin-form-actions admin-field-full">
        <a class="admin-button admin-button-secondary" href="/products">Annuler</a>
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