<h1>Nouveau client</h1>


<form method="POST" action="/clients" onsubmit="return submitForm(this);">
    <div>
        <label for="nom">Nom *</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($old['nom'] ?? '') ?>">
        <?php if (isset($errors['nom'])): ?><span style="color:red;"><?= $errors['nom'] ?></span><?php endif; ?>
    </div>
    <div>
        <label for="prenom">Prénom *</label>
        <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($old['prenom'] ?? '') ?>">
        <?php if (isset($errors['prenom'])): ?><span style="color:red;"><?= $errors['prenom'] ?></span><?php endif; ?>
    </div>
    <div>
        <label for="email">Email *</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>">
        <?php if (isset($errors['email'])): ?><span style="color:red;"><?= $errors['email'] ?></span><?php endif; ?>
    </div>
    <div>
        <label for="telephone">Téléphone</label>
        <input type="text" id="telephone" name="telephone" value="<?= htmlspecialchars($old['telephone'] ?? '') ?>">
    </div>
    <div>
        <label for="mot_de_passe">Mot de passe * (6 caractères min.)</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe">
        <?php if (isset($errors['mot_de_passe'])): ?><span style="color:red;"><?= $errors['mot_de_passe'] ?></span><?php endif; ?>
    </div>
    
    <button type="submit" id="submit-btn" style="min-width: 140px;">Créer</button>
    <a href="/clients">Annuler</a>
</form>


<script>
function submitForm(form) {
    const btn = form.querySelector('#submit-btn');
    btn.disabled = true;
    btn.innerText = 'Création...'; 
    
    setTimeout(function() {
        form.submit();
    }, 1000);
    
    return false;
}
</script>