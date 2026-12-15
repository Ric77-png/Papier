
<?php
/** @var array<string, mixed> $product */

$stock = (int) $product['quantite_stock'];
$seuil = (int) $product['seuil_alerte'];

if ($stock <= 0) {
    $stockLabel = 'Épuisé';
    $stockClass = 'product-stock-empty';
} elseif ($stock <= $seuil) {
    $stockLabel = 'Stock bas';
    $stockClass = 'product-stock-low';
} else {
    $stockLabel = 'Disponible';
    $stockClass = 'product-stock-available';
}
?>

<head>
    <title>
        <?= htmlspecialchars((string) $product['nom'], ENT_QUOTES, 'UTF-8') ?> - ITARATASY
    </title>

    <meta name="description"
          content="Découvrez les détails de ce produit sur ITARATASY.">

    <link rel="stylesheet" href="/css/detail-produit.css">
</head>

<div class="product-detail-page">

    <!-- EN-TÊTE -->
    <header class="product-detail-header">
        <div>
            <span class="product-detail-eyebrow">✿ NOTRE CATALOGUE</span>
            <h1>Fiche produit</h1>
            <p>Découvrez tous les détails de cet article.</p>
        </div>

        <a href="/accueil" class="product-back">
            ← Retour aux produits
        </a>
    </header>

    <!-- FICHE PRINCIPALE -->
    <section class="product-sheet">

        <div class="product-sheet-decoration">✿</div>

        <div class="product-sheet-top">
            <span class="product-category-tag">
                <?= htmlspecialchars((string) $product['categorie_nom'], ENT_QUOTES, 'UTF-8') ?>
            </span>

            <span class="product-stock-badge <?= $stockClass ?>">
                <?= htmlspecialchars($stockLabel, ENT_QUOTES, 'UTF-8') ?>
            </span>
        </div>

        <div class="product-main-content">

            <div class="product-illustration">
                <span>✎</span>
                <small>COLLECTION TARATASY</small>
            </div>

            <div class="product-main-info">

                <span class="product-reference">
                    RÉFÉRENCE :
                    <?= htmlspecialchars((string) ($product['reference'] ?? '-'), ENT_QUOTES, 'UTF-8') ?>
                </span>

                <h2>
                    <?= htmlspecialchars((string) $product['nom'], ENT_QUOTES, 'UTF-8') ?>
                </h2>

                <div class="product-price-card">
                    <span>Prix du produit</span>
                    <strong>
                        <?= number_format((float) $product['prix'], 0, ',', ' ') ?> Ar
                    </strong>
                </div>

            </div>
        </div>

        <div class="product-sheet-divider">
            <span></span>
            <span>✦</span>
            <span></span>
        </div>

        <!-- DESCRIPTION -->
        <div class="product-description-section">
            <span class="product-section-label">À PROPOS DE L'ARTICLE</span>
            <h3>Description</h3>

            <p>
                <?= nl2br(htmlspecialchars((string) ($product['description'] ?: 'Aucune description disponible.'), ENT_QUOTES, 'UTF-8')) ?>
            </p>
        </div>


    </section>

    <!-- RETOUR -->
    <div class="product-detail-footer">
        <a href="/accueil">
            ← Continuer à découvrir nos produits
        </a>
    </div>

</div>
