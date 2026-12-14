<h1>Nouvelle catégorie</h1>

<form method="POST" action="/categories" onsubmit="return submitForm(this);">
    <div>
        <label for="nom">Nom *</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($old['nom'] ?? '') ?>">
        <?php if (isset($errors['nom'])): ?><span style="color:red;"><?= $errors['nom'] ?></span><?php endif; ?>
    </div>
    <div>
        <label for="description">Description</label>
        <textarea id="description" name="description"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
    </div>

    <button type="submit" id="submit-btn">Créer</button>
    <a href="/categories">Annuler</a>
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