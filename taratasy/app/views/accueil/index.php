<h1>Liste des produits</h1>
<a href="/accueil/mes-commandes">
    Mes commandes
</a>
<form method="POST" action="/logout">
    <button type="submit">Se déconnecter</button>
</form>

<table border="1" style="margin-top: 20px;">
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