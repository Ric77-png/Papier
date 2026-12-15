<h1>Liste des catégories</h1>
<a href="/categories/create">+ Nouvelle catégorie</a>

<table border="1" style="margin-top: 20px;">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $cat): ?>
        <tr>
            <td><?= htmlspecialchars((string)$cat['id']) ?></td>
            <td><?= htmlspecialchars($cat['nom']) ?></td>
            <td><?= htmlspecialchars($cat['description'] ?? '-') ?></td>
            <td>
                <a href="/categories/<?= $cat['id'] ?>/edit">Modifier</a>
                <form method="POST" action="/categories/<?= $cat['id'] ?>/delete" style="display:inline;" 
                      onsubmit="if(confirm('Supprimer cette catégorie ?')) { this.querySelector('button').disabled = true; this.querySelector('button').innerText = '...'; return true; } else { return false; }">
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<a href="/clients">Retour</a>

<!-- suppression définitive -->
<div>
<?php if (($_SESSION['role'] ?? '') === 'administrateur'): ?>
    <form method="POST" action="/categories/<?= $cat['id'] ?>/force-delete" style="display:inline;"
          onsubmit="return confirm('Supprimer DÉFINITIVEMENT cette catégorie ? Cette action est irréversible.');">
        <button type="submit" style="color:red;">Supprimer définitivement</button>
    </form>
<?php endif; ?>
</div>