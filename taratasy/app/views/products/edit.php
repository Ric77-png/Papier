<h1>Modifier le produit</h1>

<form method="POST" action="/products/<?= $product['id'] ?>" onsubmit="return submitForm(this);">
    <div>
        <label for="reference">Référence</label>
        <input type="text" id="reference" name="reference" value="<?= htmlspecialchars($old['reference'] ?? $product['reference'] ?? '') ?>">
    </div>
    <div>
        <label for="nom">Nom *</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($old['nom'] ?? $product['nom']) ?>">
        <?php if (isset($errors['nom'])): ?><span style="color:red;"><?= $errors['nom'] ?></span><?php endif; ?>
    </div>
    <div>
        <label for="categorie_id">Catégorie *</label>
        <select id="categorie_id" name="categorie_id">
            <option value="">-- Choisir --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= (isset($old['categorie_id']) && $old['categorie_id'] == $cat['id']) || (!isset($old['categorie_id']) && $product['categorie_id'] == $cat['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['categorie_id'])): ?><span style="color:red;"><?= $errors['categorie_id'] ?></span><?php endif; ?>
    </div>
    <div>
        <label for="prix">Prix (Ar) *</label>
        <input type="number" id="prix" name="prix" value="<?= htmlspecialchars($old['prix'] ?? $product['prix']) ?>">
        <?php if (isset($errors['prix'])): ?><span style="color:red;"><?= $errors['prix'] ?></span><?php endif; ?>
    </div>
    <div>
        <label for="quantite_stock">Quantité en stock *</label>
        <input type="number" id="quantite_stock" name="quantite_stock" value="<?= htmlspecialchars($old['quantite_stock'] ?? $product['quantite_stock']) ?>">
        <?php if (isset($errors['quantite_stock'])): ?><span style="color:red;"><?= $errors['quantite_stock'] ?></span><?php endif; ?>
    </div>
    <div>
        <label for="seuil_alerte">Seuil d'alerte</label>
        <input type="number" id="seuil_alerte" name="seuil_alerte" value="<?= htmlspecialchars($old['seuil_alerte'] ?? $product['seuil_alerte']) ?>">
    </div>

    <button type="submit" id="submit-btn">Enregistrer</button>
    <a href="/products">Annuler</a>
</form>

<script>
function submitForm(form) {
    const btn = form.querySelector('#submit-btn');
    btn.disabled = true;
    btn.innerText = 'Enregistrement...';
    setTimeout(function() { form.submit(); }, 1000);
    return false;
}
</script>