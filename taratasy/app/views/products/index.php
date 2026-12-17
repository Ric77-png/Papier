<link rel="stylesheet" href="/css/admin-catalog.css">
<?php /** @var int $lowStockCount */ ?>

<main class="admin-catalog-page">
<header class="admin-page-header">
    <div>
        <span class="admin-eyebrow">Administration · Catalogue</span>
        <h1>Liste des produits</h1>
        <p>Consultez les références, les prix et les niveaux de stock.</p>
    </div>
<?php if (in_array($user_role ?? '', ['gestionnaire', 'administrateur'], true)): ?>
    <a class="admin-button" href="/products/create">+ Nouveau produit</a>
<?php endif; ?>
</header>

<?php if (in_array($user_role ?? '', ['gestionnaire', 'administrateur'], true) && $lowStockCount > 0): ?>
    <section class="dashboard-orders-section dashboard-stock-alert" role="alert">
        <div class="dashboard-section-heading">
            <div>
                <span class="admin-eyebrow">Attention requise</span>
                <h2>⚠ Stocks bas</h2>
                <p>
                    <?= (int) $lowStockCount ?> produit<?= $lowStockCount > 1 ? 's sont' : ' est' ?>
                    au niveau ou sous <?= $lowStockCount > 1 ? 'leur' : 'son' ?> seuil d'alerte.
                </p>
            </div>
            <a class="admin-button admin-button-danger" href="/products?status=low">
                Voir les produits concernés →
            </a>
        </div>
    </section>
<?php endif; ?>

<?php
/** @var array<string, mixed> $filters */
/** @var array<string, string> $sortLinks */
/** @var array<int, array<string, mixed>> $categories */
?>
<section class="admin-filter-card">
<form class="admin-filter-form" method="GET" action="/products" data-list-search>
    <div class="admin-field">
        <label for="product-search">Rechercher un produit</label>
        <input id="product-search" type="search" name="q" value="<?= htmlspecialchars((string) ($filters['q'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="Nom, référence, description" data-search-debounce>
    </div>
    <div class="admin-field">
        <label for="product-category">Catégorie</label>
        <select id="product-category" name="category" data-submit-change>
            <option value="">Toutes</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>" <?= (string) ($filters['category'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>><?= htmlspecialchars((string) $category['nom'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="admin-field">
        <label for="product-stock">Stock</label>
        <select id="product-stock" name="status" data-submit-change>
            <option value="">Tous</option>
            <option value="available" <?= ($filters['status'] ?? '') === 'available' ? 'selected' : '' ?>>Disponible</option>
            <option value="low" <?= ($filters['status'] ?? '') === 'low' ? 'selected' : '' ?>>Stock bas</option>
        </select>
    </div>
    <input type="hidden" name="sort" value="<?= htmlspecialchars((string) ($sort ?? 'nom'), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="direction" value="<?= htmlspecialchars((string) ($direction ?? 'asc'), ENT_QUOTES, 'UTF-8') ?>">
    <div class="admin-filter-actions">
        <button class="admin-button" type="submit">Filtrer</button>
        <a class="admin-button admin-button-secondary" href="<?= htmlspecialchars($resetUrl ?? '/products', ENT_QUOTES, 'UTF-8') ?>">Réinitialiser</a>
    </div>
</form>
</section>

<div class="admin-table-wrap">
<table class="admin-table">
    <thead>
        <tr>
            <th><a href="<?= htmlspecialchars($sortLinks['reference'], ENT_QUOTES, 'UTF-8') ?>">Référence ↕</a></th>
            <th><a href="<?= htmlspecialchars($sortLinks['nom'], ENT_QUOTES, 'UTF-8') ?>">Nom ↕</a></th>
            <th><a href="<?= htmlspecialchars($sortLinks['categorie'], ENT_QUOTES, 'UTF-8') ?>">Catégorie ↕</a></th>
            <th><a href="<?= htmlspecialchars($sortLinks['prix'], ENT_QUOTES, 'UTF-8') ?>">Prix ↕</a></th>
            <th><a href="<?= htmlspecialchars($sortLinks['stock'], ENT_QUOTES, 'UTF-8') ?>">Stock ↕</a></th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($products)): ?>
            <tr><td class="admin-empty-cell" colspan="7">Aucun produit ne correspond à votre recherche ou à vos filtres.</td></tr>
        <?php endif; ?>
        <?php foreach ($products as $product): ?>
        <tr>
            <td><?= htmlspecialchars($product['reference'] ?? '-') ?></td>
            <td><?= htmlspecialchars($product['nom']) ?></td>
            <td><?= htmlspecialchars($product['categorie_nom']) ?></td>
            <td><?= htmlspecialchars((string)$product['prix']) ?> Ar</td>
            <td><?= htmlspecialchars((string)$product['quantite_stock']) ?></td>
            <td>
                <!-- Mise en évidence si le stock est bas -->
                <?php if ($product['quantite_stock'] <= $product['seuil_alerte']): ?>
                    <span class="admin-status admin-status-low">Stock bas</span>
                <?php else: ?>
                    <span class="admin-status admin-status-ok">Disponible</span>
                <?php endif; ?>
            </td>
           <td><div class="admin-row-actions">
    <a href="/products/<?= $product['id'] ?>">Voir</a>
    <?php if (($user_role ?? '') === 'administrateur'): ?>
        <a href="/products/<?= $product['id'] ?>/edit">Modifier</a>
        <form method="POST" action="/products/<?= $product['id'] ?>/delete"
              data-confirm="Supprimer ce produit ?" data-confirm-pending="Suppression…">
            <button class="admin-button admin-button-danger" type="submit">Supprimer</button>
        </form>
    <?php endif; ?>
    <?php if (($user_role ?? '') === 'administrateur'): ?>
        <form method="POST" action="/products/<?= $product['id'] ?>/force-delete"
              data-confirm="Supprimer DÉFINITIVEMENT ce produit ? Cette action est irréversible.">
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