<link rel="stylesheet" href="/css/admin-catalog.css">

<main class="admin-catalog-page">
<header class="admin-page-header">
    <div>
        <span class="admin-eyebrow">Administration · Catalogue</span>
        <h1>Liste des catégories</h1>
        <p>Organisez les familles de produits de votre boutique.</p>
    </div>
<?php if (($user_role ?? '') === 'administrateur'): ?>
    <a class="admin-button" href="/categories/create">+ Nouvelle catégorie</a>
<?php endif; ?>
</header>

<?php
/** @var array<string, mixed> $filters */
/** @var array<string, string> $sortLinks */
?>
<section class="admin-filter-card">
<form class="admin-filter-form admin-filter-form-categories" method="GET" action="/categories" data-list-search>
    <div class="admin-field">
        <label for="category-search">Rechercher une catégorie</label>
        <input id="category-search" type="search" name="q" value="<?= htmlspecialchars((string) ($filters['q'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="Nom ou description" data-search-debounce>
    </div>
    <div class="admin-field">
        <label for="category-status">État</label>
        <select id="category-status" name="status" data-submit-change>
            <option value="active" <?= ($filters['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Actives</option>
            <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactives</option>
            <option value="all" <?= ($filters['status'] ?? '') === 'all' ? 'selected' : '' ?>>Toutes</option>
        </select>
    </div>
    <input type="hidden" name="sort" value="<?= htmlspecialchars((string) ($sort ?? 'nom'), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="direction" value="<?= htmlspecialchars((string) ($direction ?? 'asc'), ENT_QUOTES, 'UTF-8') ?>">
    <div class="admin-filter-actions">
        <button class="admin-button" type="submit">Filtrer</button>
        <a class="admin-button admin-button-secondary" href="<?= htmlspecialchars($resetUrl ?? '/categories', ENT_QUOTES, 'UTF-8') ?>">Réinitialiser</a>
    </div>
</form>
</section>

<div class="admin-table-wrap">
<table class="admin-table">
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
            <tr><td class="admin-empty-cell" colspan="4">Aucune catégorie ne correspond à votre recherche ou à vos filtres.</td></tr>
        <?php endif; ?>
        <?php foreach ($categories as $cat): ?>
        <tr>
            <td><?= htmlspecialchars((string)$cat['id']) ?></td>
            <td><?= htmlspecialchars($cat['nom']) ?></td>
            <td><?= htmlspecialchars($cat['description'] ?? '-') ?></td>
            <td><div class="admin-row-actions">
                <a href="/categories/<?= $cat['id'] ?>/edit">Modifier</a>
                <form method="POST" action="/categories/<?= $cat['id'] ?>/delete"
                      onsubmit="if(confirm('Supprimer cette catégorie ?')) { this.querySelector('button').disabled = true; this.querySelector('button').innerText = '...'; return true; } else { return false; }">
                    <button class="admin-button admin-button-danger" type="submit">Supprimer</button>
                </form>
                <?php if (($user_role ?? '') === 'administrateur'): ?>
                    <form method="POST" action="/categories/<?= $cat['id'] ?>/force-delete"
                          onsubmit="return confirm('Supprimer DÉFINITIVEMENT cette catégorie ? Cette action est irréversible.');">
                        <button class="admin-button admin-button-danger" type="submit">Supprimer définitivement</button>
                    </form>
                <?php endif; ?>
            </div></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<a class="admin-back-link" href="/admin/tableau-de-bord">← Retour au tableau de bord</a>

<script src="/js/list-search.js" nonce="<?= htmlspecialchars($nonce ?? '', ENT_QUOTES, 'UTF-8') ?>" defer></script>
</main>