<link rel="stylesheet" href="/css/admin-catalog.css">

<main class="admin-catalog-page">
<header class="admin-page-header">
    <div>
        <span class="admin-eyebrow">Administration · Catalogue</span>
        <h1>Détail du produit</h1>
        <p>Consultez les informations et la disponibilité de ce produit.</p>
    </div>
</header>

<section class="admin-detail-card">
    <dl class="admin-detail-grid">
        <div class="admin-detail-item">
            <dt>Référence</dt>
            <dd><?= htmlspecialchars($product['reference'] ?? '-') ?></dd>
        </div>
        <div class="admin-detail-item">
            <dt>Nom</dt>
            <dd><?= htmlspecialchars($product['nom']) ?></dd>
        </div>
        <div class="admin-detail-item">
            <dt>Catégorie</dt>
            <dd><?= htmlspecialchars($product['categorie_nom']) ?></dd>
        </div>
        <div class="admin-detail-item">
            <dt>Description</dt>
            <dd><?= htmlspecialchars($product['description'] ?? '-') ?></dd>
        </div>
        <div class="admin-detail-item">
            <dt>Prix</dt>
            <dd><?= htmlspecialchars((string) $product['prix']) ?> Ar</dd>
        </div>
        <div class="admin-detail-item">
            <dt>Quantité en stock</dt>
            <dd><?= htmlspecialchars((string) $product['quantite_stock']) ?></dd>
        </div>
        <div class="admin-detail-item">
            <dt>Seuil d'alerte</dt>
            <dd><?= htmlspecialchars((string) $product['seuil_alerte']) ?></dd>
        </div>
        <div class="admin-detail-item">
            <dt>Statut</dt>
            <dd>
                <?php if ($product['quantite_stock'] <= $product['seuil_alerte']): ?>
                    <span class="admin-status admin-status-low">Stock bas</span>
                <?php else: ?>
                    <span class="admin-status admin-status-ok">Disponible</span>
                <?php endif; ?>
            </dd>
        </div>
    </dl>
</section>

<a class="admin-back-link" href="/products">← Retour à la liste des produits</a>
</main>