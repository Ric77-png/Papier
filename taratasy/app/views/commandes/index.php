<?php
/** @var array<string, mixed> $filters */
/** @var array<string, string> $sortLinks */
/** @var array<string, string|null> $pagination */
/** @var array<int, array<string, mixed>> $categories */
/** @var int $page */
/** @var int $totalPages */
?>
<link rel="stylesheet" href="/css/admin-catalog.css">

<main class="admin-catalog-page">
    <header class="admin-page-header">
        <div>
            <span class="admin-eyebrow">Administration · Ventes</span>
            <h1>Liste des commandes</h1>
            <p>Recherchez, filtrez et suivez les commandes de la boutique.</p>
        </div>
        <a class="admin-button" href="/commandes/create">+ Créer une commande</a>
    </header>

    <a href="/commandes/historique-statuts" class="admin-button admin-button-secondary">
        Voir l'historique des commandes
    </a>
    <a href="/clients" class="admin-button admin-button-secondary">
            ← Retour aux clients
        </a>
    <section class="admin-filter-card">
        <form class="admin-filter-form order-filter-form" method="GET" action="/commandes" data-list-search>
            <div class="admin-field">
                <label for="order-search">Commande ou client</label>
                <input id="order-search" type="search" name="q"
                    value="<?= htmlspecialchars((string) ($filters['q'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="N° commande, nom, e-mail" data-search-debounce>
            </div>
            <div class="admin-field">
                <label for="order-status">Statut</label>
                <select id="order-status" name="status" data-submit-change>
                    <option value="">Tous les statuts</option>
                    <?php foreach (['en_attente' => 'En attente', 'validee' => 'Validée', 'en_preparation' => 'En préparation', 'terminee' => 'Terminée', 'annulee' => 'Annulée'] as $value => $label): ?>
                        <option value="<?= $value ?>" <?= ($filters['status'] ?? '') === $value ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="admin-field">
                <label for="order-date-from">Du</label>
                <input id="order-date-from" type="date" name="date_from"
                    value="<?= htmlspecialchars((string) ($filters['date_from'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    data-submit-change>
            </div>
            <div class="admin-field">
                <label for="order-date-to">Au</label>
                <input id="order-date-to" type="date" name="date_to"
                    value="<?= htmlspecialchars((string) ($filters['date_to'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    data-submit-change>
            </div>
            <div class="admin-field">
                <label for="order-category">Catégorie de produit</label>
                <select id="order-category" name="category" data-submit-change>
                    <option value="">Toutes</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>" <?= (string) ($filters['category'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars((string) $category['nom'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <input type="hidden" name="sort"
                value="<?= htmlspecialchars((string) ($sort ?? 'date'), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="direction"
                value="<?= htmlspecialchars((string) ($direction ?? 'desc'), ENT_QUOTES, 'UTF-8') ?>">
            <div class="admin-filter-actions">
                <button class="admin-button" type="submit">Filtrer</button>
                <a class="admin-button admin-button-secondary"
                    href="<?= htmlspecialchars($resetUrl ?? '/commandes', ENT_QUOTES, 'UTF-8') ?>">Réinitialiser</a>
            </div>
        </form>
    </section>

    <div class="admin-table-wrap">
        <table class="admin-table order-list-table">
            <thead>
                <tr>
                    <th><a href="<?= htmlspecialchars($sortLinks['id'], ENT_QUOTES, 'UTF-8') ?>">ID ↕</a></th>
                    <th><a href="<?= htmlspecialchars($sortLinks['client'], ENT_QUOTES, 'UTF-8') ?>">Client ↕</a></th>
                    <th><a href="<?= htmlspecialchars($sortLinks['date'], ENT_QUOTES, 'UTF-8') ?>">Date de la commande
                            ↕</a></th>
                    <th><a href="<?= htmlspecialchars($sortLinks['montant'], ENT_QUOTES, 'UTF-8') ?>">Montant total
                            ↕</a></th>
                    <th><a href="<?= htmlspecialchars($sortLinks['statut'], ENT_QUOTES, 'UTF-8') ?>">Statut ↕</a></th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($commandes)): ?>
                    <tr>
                        <td class="admin-empty-cell" colspan="6">Aucune commande ne correspond à votre recherche ou à vos
                            filtres.</td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($commandes as $commande): ?>
                    <tr>
                        <td><strong
                                class="dashboard-order-number">#<?= htmlspecialchars((string) $commande['id']) ?></strong>
                        </td>
                        <td><?= htmlspecialchars($commande['nom_utilisateur']) ?></td>
                        <td><?= htmlspecialchars($commande['date_commande']) ?></td>
                        <td><strong
                                class="dashboard-order-amount"><?= number_format((float) $commande['montant_total'], 0, ',', ' ') ?>
                                Ar</strong></td>
                        <td><span class="order-status-chip"
                                data-status="<?= htmlspecialchars((string) $commande['statut'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($commande['statut']) ?></span>
                        </td>
                        <td>
                            <div class="admin-row-actions"><a class="dashboard-order-detail"
                                    href="/commandes/<?= (int) $commande['id'] ?>">Voir la commande →</a></div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <nav class="admin-pagination" aria-label="Pagination des commandes">
        <?php if ($pagination['previous'] !== null): ?>
            <a class="admin-button admin-button-secondary"
                href="<?= htmlspecialchars($pagination['previous'], ENT_QUOTES, 'UTF-8') ?>">← Précédent</a>
        <?php else: ?>
            <span></span>
        <?php endif; ?>
        <strong>Page <?= $page ?> / <?= $totalPages ?></strong>
        <?php if ($pagination['next'] !== null): ?>
            <a class="admin-button admin-button-secondary"
                href="<?= htmlspecialchars($pagination['next'], ENT_QUOTES, 'UTF-8') ?>">Suivant →</a>
        <?php else: ?>
            <span></span>
        <?php endif; ?>
    </nav>

    <script src="/js/list-search.js" nonce="<?= htmlspecialchars($nonce ?? '', ENT_QUOTES, 'UTF-8') ?>" defer></script>
</main>