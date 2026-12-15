<h1>Liste des catégories</h1>
<a href="/categories/create">+ Nouvelle catégorie</a>

<?php
/** @var array<string, mixed> $filters */
/** @var array<string, string> $sortLinks */
?>
<form method="GET" action="/categories" data-list-search style="margin-top: 16px;">
    <label>Rechercher une catégorie
        <input type="search" name="q" value="<?= htmlspecialchars((string) ($filters['q'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="Nom ou description" data-search-debounce>
    </label>
    <label>État
        <select name="status" data-submit-change>
            <option value="active" <?= ($filters['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Actives</option>
            <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactives</option>
            <option value="all" <?= ($filters['status'] ?? '') === 'all' ? 'selected' : '' ?>>Toutes</option>
        </select>
    </label>
    <input type="hidden" name="sort" value="<?= htmlspecialchars((string) ($sort ?? 'nom'), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="direction" value="<?= htmlspecialchars((string) ($direction ?? 'asc'), ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit">Rechercher / filtrer</button>
    <a href="<?= htmlspecialchars($resetUrl ?? '/categories', ENT_QUOTES, 'UTF-8') ?>">Réinitialiser</a>
</form>

<table border="1" style="margin-top: 20px;">
    <thead>
        <tr>
            <th><a href="<?= htmlspecialchars($sortLinks['id'], ENT_QUOTES, 'UTF-8') ?>">ID ↕</a></th>
            <th><a href="<?= htmlspecialchars($sortLinks['nom'], ENT_QUOTES, 'UTF-8') ?>">Nom ↕</a></th>
            <th><a href="<?= htmlspecialchars($sortLinks['description'], ENT_QUOTES, 'UTF-8') ?>">Description ↕</a></th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($categories)): ?>
            <tr><td colspan="4">Aucune catégorie ne correspond à votre recherche ou à vos filtres.</td></tr>
        <?php endif; ?>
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
<<<<<<< HEAD

<!-- suppression définitive -->
<div>
<?php if (($_SESSION['role'] ?? '') === 'administrateur'): ?>
    <form method="POST" action="/categories/<?= $cat['id'] ?>/force-delete" style="display:inline;"
          onsubmit="return confirm('Supprimer DÉFINITIVEMENT cette catégorie ? Cette action est irréversible.');">
        <button type="submit" style="color:red;">Supprimer définitivement</button>
    </form>
<?php endif; ?>
</div>
=======
<script src="/js/list-search.js" defer></script>
>>>>>>> 532724d01726520a873aa09995bb2e25c637ec12
