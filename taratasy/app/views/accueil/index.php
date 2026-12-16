<?php
/** @var array<int, array<string, mixed>> $products */
/** @var array<string, mixed> $filters */
/** @var array<string, string> $sortLinks */
/** @var array<int, array<string, mixed>> $categories */
/** @var string|null $prenom */

$prenomAffiche = htmlspecialchars(
    (string) ($prenom ?? 'Utilisateur'),
    ENT_QUOTES,
    'UTF-8'
);

?>

<head>
    <title>Accueil - ITARATASY</title>
    <meta name="description"
        content="Bienvenue sur ITARATASY, votre espace client pour découvrir nos produits et passer vos commandes en ligne.">
    <link rel="stylesheet" href="/css/accueil.css">
</head>

<div class="home-page">

    <nav class="home-actions">
        <a href="/accueil/mes-commandes" class="action-link action-orders">
            Mes commandes
        </a>

        <a href="/profil" class="action-link action-profile">
            Mon profil
        </a>

        <form method="POST" action="/logout">
            <button type="submit" class="action-link action-logout">
                Se déconnecter
            </button>
        </form>
    </nav>

    <!-- Bienvenue -->
    <section class="welcome-card">
        <div class="welcome-content">
            <span class="welcome-label">VOTRE ESPACE ITARATASY</span>

            <h1>Bonjour <?= $prenomAffiche ?> !</h1>

            <p>
                Heureux de vous retrouver. Découvrez nos produits
                et trouvez tout ce dont vous avez besoin.
            </p>

            <a href="#liste-produits" class="welcome-button">
                Découvrir les produits →
            </a>
        </div>

        <div class="welcome-decoration" aria-hidden="true">
            <span class="decoration-circle circle-one"></span>
            <span class="decoration-circle circle-two"></span>
            <span class="decoration-circle circle-three"></span>
            <span class="decoration-symbol">✿</span>
        </div>
    </section>

    <!-- Catalogue -->
    <section class="products-section" id="liste-produits">

        <div class="section-heading">
            <div>
                <span class="section-eyebrow">NOTRE CATALOGUE</span>
                <h2>Nos produits</h2>
                <p>Explorez notre sélection et trouvez votre bonheur.</p>
            </div>
        </div>

        <!-- Recherche et filtres -->
        <form method="GET" action="/accueil" class="filter-card" data-list-search>

            <div class="search-field">
                <label for="search-product">Rechercher un produit</label>
                <input type="search" id="search-product" name="q"
                    value="<?= htmlspecialchars((string) ($filters['q'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Nom, référence, description..." data-search-debounce>
            </div>

            <div class="filter-field">
                <label for="category">Catégorie</label>
                <select name="category" id="category" data-submit-change>
                    <option value="">Toutes les catégories</option>

                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>" <?= (string) ($filters['category'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars((string) $category['nom'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-field">
                <label for="status">Disponibilité</label>
                <select name="status" id="status" data-submit-change>
                    <option value="">Tous les stocks</option>
                    <option value="available" <?= ($filters['status'] ?? '') === 'available' ? 'selected' : '' ?>>
                        Disponible
                    </option>
                    <option value="low" <?= ($filters['status'] ?? '') === 'low' ? 'selected' : '' ?>>
                        Stock bas
                    </option>
                </select>
            </div>

            <input type="hidden" name="sort"
                value="<?= htmlspecialchars((string) ($sort ?? 'nom'), ENT_QUOTES, 'UTF-8') ?>">

            <input type="hidden" name="direction"
                value="<?= htmlspecialchars((string) ($direction ?? 'asc'), ENT_QUOTES, 'UTF-8') ?>">

            <div class="filter-buttons">
                <button type="submit" class="filter-submit">
                    Rechercher
                </button>

                <a href="<?= htmlspecialchars($resetUrl ?? '/accueil', ENT_QUOTES, 'UTF-8') ?>" class="filter-reset">
                    Réinitialiser
                </a>
            </div>
        </form>

        <!-- Tri -->
        <div class="catalog-toolbar">
            <span class="product-count">
                <?= count($products) ?> produit(s) disponible(s)
            </span>

            <div class="sort-options">
                <span>Trier par :</span>
                <a href="<?= htmlspecialchars($sortLinks['nom'], ENT_QUOTES, 'UTF-8') ?>">Nom</a>
                <a href="<?= htmlspecialchars($sortLinks['prix'], ENT_QUOTES, 'UTF-8') ?>">Prix</a>
                <a href="<?= htmlspecialchars($sortLinks['stock'], ENT_QUOTES, 'UTF-8') ?>">Stock</a>
            </div>
        </div>

        <!-- Cartes produits -->
        <?php if (empty($products)): ?>

            <div class="empty-products">
                <span class="empty-icon">✿</span>
                <h3>Aucun produit trouvé</h3>
                <p>Essayez de modifier votre recherche ou vos filtres.</p>
                <a href="/accueil" class="empty-reset">Voir tous les produits</a>
            </div>

        <?php else: ?>

            <div class="products-grid">

                <?php foreach ($products as $product): ?>
                    <?php
                    $stock = (int) $product['quantite_stock'];
                    $seuil = (int) $product['seuil_alerte'];

                    if ($stock <= 0) {
                        $stockLabel = 'Épuisé';
                        $stockClass = 'stock-empty';
                    } elseif ($stock <= $seuil) {
                        $stockLabel = 'Bientôt épuisé';
                        $stockClass = 'stock-low';
                    } else {
                        $stockLabel = 'Disponible';
                        $stockClass = 'stock-available';
                    }
                    ?>

                    <article class="product-card">

                        <div class="product-card-top">
                            <span class="product-category">
                                <?= htmlspecialchars((string) $product['categorie_nom'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </div>

                        <div class="product-card-content">
                            <span class="product-reference">
                                Réf. <?= htmlspecialchars((string) ($product['reference'] ?? '-'), ENT_QUOTES, 'UTF-8') ?>
                            </span>

                            <h3 class="product-name">
                                <?= htmlspecialchars((string) $product['nom'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <?php if (!empty($product['description'])): ?>
                                <p class="product-description">
                                    <?= htmlspecialchars((string) $product['description'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            <?php else: ?>
                                <p class="product-description">
                                    Découvrez ce produit dans notre catalogue.
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="product-card-footer">
                            <div class="product-price-block">
                                <span class="price-label">Prix</span>
                                <strong class="product-price">
                                    <?= htmlspecialchars((string) $product['prix'], ENT_QUOTES, 'UTF-8') ?> Ar
                                </strong>
                            </div>

                            <span class="stock-badge <?= $stockClass ?>">
                                <?= $stockLabel ?>
                            </span>
                        </div>

                        <a href="/accueil/<?= (int) $product['id'] ?>" class="view-product">
                            Voir le produit
                            <span aria-hidden="true">→</span>
                        </a>

                    </article>
                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>
</div>

<script src="/js/list-search.js" nonce="<?= htmlspecialchars($nonce ?? '', ENT_QUOTES, 'UTF-8') ?>" defer></script>