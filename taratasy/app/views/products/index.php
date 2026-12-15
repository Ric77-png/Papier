<h1>Liste des produits</h1>
<?php if (in_array($_SESSION['role'] ?? '', ['gestionnaire', 'administrateur'], true)): ?>
    <a href="/products/create">+ Nouveau produit</a>
<?php endif; ?>

<?php
/** @var array<string, mixed> $filters */
/** @var array<string, string> $sortLinks */
/** @var array<int, array<string, mixed>> $categories */
?>
<form method="GET" action="/products" data-list-search style="margin-top: 16px;">
    <label>Rechercher un produit
        <input type="search" name="q" value="<?= htmlspecialchars((string) ($filters['q'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="Nom, référence, description" data-search-debounce>
    </label>
    <label>Catégorie
        <select name="category" data-submit-change>
            <option value="">Toutes</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>" <?= (string) ($filters['category'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>><?= htmlspecialchars((string) $category['nom'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Stock
        <select name="status" data-submit-change>
            <option value="">Tous</option>
            <option value="available" <?= ($filters['status'] ?? '') === 'available' ? 'selected' : '' ?>>Disponible</option>
            <option value="low" <?= ($filters['status'] ?? '') === 'low' ? 'selected' : '' ?>>Stock bas</option>
        </select>
    </label>
    <input type="hidden" name="sort" value="<?= htmlspecialchars((string) ($sort ?? 'nom'), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="direction" value="<?= htmlspecialchars((string) ($direction ?? 'asc'), ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit">Rechercher / filtrer</button>
    <a href="<?= htmlspecialchars($resetUrl ?? '/products', ENT_QUOTES, 'UTF-8') ?>">Réinitialiser</a>
</form>

<table border="1" style ="margin-top: 20px;">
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
            <tr><td colspan="7">Aucun produit ne correspond à votre recherche ou à vos filtres.</td></tr>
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
                    <span style="color: red; font-weight: bold;">Stock bas</span>
                <?php else: ?>
                    <span style="color: green;">OK</span>
                <?php endif; ?>
            </td>
           <td>
    <a href="/products/<?= $product['id'] ?>">Voir</a>
    <?php if (in_array($_SESSION['role'] ?? '', ['gestionnaire', 'administrateur'], true)): ?>
        <a href="/products/<?= $product['id'] ?>/edit">Modifier</a>
        <form method="POST" action="/products/<?= $product['id'] ?>/delete" style="display:inline;"
              onsubmit="if(confirm('Supprimer ce produit ?')) { this.querySelector('button').disabled = true; this.querySelector('button').innerText = '...'; return true; } else { return false; }">
            <button type="submit">Supprimer</button>
        </form>
    <?php endif; ?>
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
    <form method="POST" action="/products/<?= $product['id'] ?>/force-delete" style="display:inline;"
          onsubmit="return confirm('Supprimer DÉFINITIVEMENT ce produit? Cette action est irréversible.');">
        <button type="submit" style="color:red;">Supprimer définitivement</button>
    </form>
<?php endif; ?>
</div>
=======
<script src="/js/list-search.js" defer></script>
>>>>>>> 532724d01726520a873aa09995bb2e25c637ec12
