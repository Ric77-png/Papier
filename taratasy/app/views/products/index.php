<h1>Liste des produits</h1>
<?php if (in_array($_SESSION['role'] ?? '', ['gestionnaire', 'administrateur'], true)): ?>
    <a href="/products/create">+ Nouveau produit</a>
<?php endif; ?>

<table border="1" style ="margin-top: 20px;">
    <thead>
        <tr>
            <th>Référence</th>
            <th>Nom</th>
            <th>Catégorie</th>
            <th>Prix</th>
            <th>Stock</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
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

<!-- suppression définitive -->
<div>
<?php if (($_SESSION['role'] ?? '') === 'administrateur'): ?>
    <form method="POST" action="/products/<?= $product['id'] ?>/force-delete" style="display:inline;"
          onsubmit="return confirm('Supprimer DÉFINITIVEMENT ce produit? Cette action est irréversible.');">
        <button type="submit" style="color:red;">Supprimer définitivement</button>
    </form>
<?php endif; ?>
</div>