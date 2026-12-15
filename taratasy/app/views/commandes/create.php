<h1>Nouvelle commande</h1>

<?php if (isset($errors['global'])): ?>
    <div style="color:red; font-weight:bold; margin-bottom:10px;"><?= htmlspecialchars($errors['global']) ?></div>
<?php endif; ?>

<form method="POST" action="/commandes" onsubmit="return submitForm(this);">
    <div>
        <label for="utilisateur_id">Client *</label>
        <select id="utilisateur_id" name="utilisateur_id">
            <option value="">-- Choisir un client --</option>
            <?php foreach ($clients as $c): ?>
                <option value="<?= $c['id'] ?>" <?= (isset($old['utilisateur_id']) && $old['utilisateur_id'] == $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['nom'] . ' ' . $c['prenom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['utilisateur_id'])): ?><span style="color:red;"><?= $errors['utilisateur_id'] ?></span><?php endif; ?>
    </div>

    <div>
        <label for="produit_id">Produit *</label>
        <select id="produit_id" name="produit_id">
            <option value="">-- Choisir un produit --</option>
            <?php foreach ($produits as $p): ?>
                <option value="<?= $p['id'] ?>" <?= (isset($old['produit_id']) && $old['produit_id'] == $p['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nom']) ?> — <?= (int)$p['prix'] ?> Ar (stock: <?= (int)$p['quantite_stock'] ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['produit_id'])): ?><span style="color:red;"><?= $errors['produit_id'] ?></span><?php endif; ?>
    </div>

    <div>
        <label for="quantite">Quantité *</label>
        <input type="number" id="quantite" name="quantite" min="1" value="<?= htmlspecialchars($old['quantite'] ?? '1') ?>">
        <?php if (isset($errors['quantite'])): ?><span style="color:red;"><?= $errors['quantite'] ?></span><?php endif; ?>
    </div>

    <button type="submit" id="submit-btn" style="min-width: 140px;">Créer la commande</button>
    <a href="/commandes">Annuler</a>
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