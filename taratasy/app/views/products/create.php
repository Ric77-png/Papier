<h1>Nouveau produit</h1>

<form method="POST" action="/products" onsubmit="return submitForm(this);">
    <div>
        <label for="reference">Référence</label>
        <input type="text" id="reference" name="reference" value="<?= htmlspecialchars($old['reference'] ?? '') ?>">
        <?php if (isset($errors['reference'])): ?><span style="color:red;"><?= $errors['reference'] ?></span><?php endif; ?>
    </div>
    <div>
        <label for="nom">Nom *</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($old['nom'] ?? '') ?>">
        <?php if (isset($errors['nom'])): ?><span style="color:red;"><?= $errors['nom'] ?></span><?php endif; ?>
    </div>
    <div>
        <label for="categorie_id">Catégorie *</label>
        <select id="categorie_id" name="categorie_id">
            <option value="">-- Choisir une catégorie --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= (isset($old['categorie_id']) && $old['categorie_id'] == $cat['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['categorie_id'])): ?><span style="color:red;"><?= $errors['categorie_id'] ?></span><?php endif; ?>
    </div>
    <div>
        <label for="prix">Prix (Ar) *</label>
        <input type="number" id="prix" name="prix" value="<?= htmlspecialchars($old['prix'] ?? '') ?>">
        <?php if (isset($errors['prix'])): ?><span style="color:red;"><?= $errors['prix'] ?></span><?php endif; ?>
    </div>
    <div>
        <label for="quantite_stock">Quantité en stock *</label>
        <input type="number" id="quantite_stock" name="quantite_stock" value="<?= htmlspecialchars($old['quantite_stock'] ?? '') ?>">
        <?php if (isset($errors['quantite_stock'])): ?><span style="color:red;"><?= $errors['quantite_stock'] ?></span><?php endif; ?>
    </div>
    <div>
        <label for="seuil_alerte">Seuil d'alerte (défaut: 5)</label>
        <input type="number" id="seuil_alerte" name="seuil_alerte" value="<?= htmlspecialchars($old['seuil_alerte'] ?? '5') ?>">
    </div>

    <button type="submit" id="submit-btn" style="min-width: 140px;">Créer</button>
    <a href="/products">Annuler</a>
</form>

<script>
function submitForm(form) {
    const btn = form.querySelector('#submit-btn');
    btn.disabled = true;
    btn.innerText = 'Création...'; 
    setTimeout(function() { form.submit(); }, 1000);
    return false;
}
</script>