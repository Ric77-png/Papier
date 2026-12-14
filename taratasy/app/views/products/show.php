<h1>Détail du produit</h1>

<p><strong>Référence :</strong> <?= htmlspecialchars($product['reference'] ?? '-') ?></p>
<p><strong>Nom :</strong> <?= htmlspecialchars($product['nom']) ?></p>
<p><strong>Catégorie :</strong> <?= htmlspecialchars($product['categorie_nom']) ?></p>
<p><strong>Description :</strong> <?= htmlspecialchars($product['description'] ?? '-') ?></p>
<p><strong>Prix :</strong> <?= htmlspecialchars((string)$product['prix']) ?> Ar</p>
<p><strong>Quantité en stock :</strong> <?= htmlspecialchars((string)$product['quantite_stock']) ?></p>
<p><strong>Seuil d'alerte :</strong> <?= htmlspecialchars((string)$product['seuil_alerte']) ?></p>
<p><strong>Statut :</strong>
    <?php if ($product['quantite_stock'] <= $product['seuil_alerte']): ?>
        <span style="color:red;font-weight:bold;">Stock bas</span>
    <?php else: ?>
        <span style="color:green;">OK</span>
    <?php endif; ?>
</p>

<a href="/products">Retour à la liste</a>