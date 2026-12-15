<h1>Liste des produits</h1>
<a href="/accueil/mes-commandes">
    Mes commandes
</a>
<p>
    <a href="/profil">Mon profil</a>
</p>
<form method="POST" action="/logout">
    <button type="submit">Se déconnecter</button>
</form>

<?php
/** @var array<string, mixed> $filters */
/** @var array<string, string> $sortLinks */
/** @var array<int, array<string, mixed>> $categories */
?>
<form method="GET" action="/accueil" data-list-search style="margin-top: 16px;">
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
    <a href="<?= htmlspecialchars($resetUrl ?? '/accueil', ENT_QUOTES, 'UTF-8') ?>">Réinitialiser</a>
</form>

<table border="1" style="margin-top: 20px;">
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
                <td><?= htmlspecialchars((string) $product['prix']) ?> Ar</td>
                <td><?= htmlspecialchars((string) $product['quantite_stock']) ?></td>
                <td>
                    <!-- Mise en évidence si le stock est bas -->
                    <?php if ($product['quantite_stock'] <= $product['seuil_alerte']): ?>
                        <span style="color: red; font-weight: bold;">Bientot epuise</span>
                    <?php else: ?>
                        <span style="color: green;">Disponible</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="/accueil/<?= (int) $product['id'] ?>">Voir</a>

                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<script src="/js/list-search.js" defer></script>