<?php
/** @var array<string, mixed> $filters */
/** @var array<string, string> $sortLinks */

$statuts = [
    'en_attente' => 'En attente',
    'validee' => 'Validée',
    'en_preparation' => 'En préparation',
    'terminee' => 'Terminée',
    'annulee' => 'Annulée',
];

$classesStatut = [
    'en_attente' => 'status-pending',
    'validee' => 'status-validated',
    'en_preparation' => 'status-preparing',
    'terminee' => 'status-completed',
    'annulee' => 'status-cancelled',
];
?>
<head>
    <title>Mes commandes - ITARATASY</title>
    <meta name="description"
          content="Retrouvez toutes vos commandes passées sur ITARATASY et suivez leur évolution.">
    <link rel="stylesheet" href="/css/commandes.css">
</head>

<div class="orders-page">

    <header class="orders-header">
        <div>
            <span class="orders-eyebrow">VOTRE ESPACE CLIENT</span>
            <h1>Mes commandes</h1>
            <p>Retrouvez toutes vos commandes et suivez leur évolution.</p>
        </div>

        <a href="/accueil" class="orders-back">
            ← Retour aux produits
        </a>
    </header>

    <form method="GET"
          action="/accueil/mes-commandes"
          class="orders-filters"
          data-list-search>

        <div class="order-field order-search">
            <label for="order-search">Rechercher une commande</label>
            <input
                type="search"
                id="order-search"
                name="q"
                value="<?= htmlspecialchars((string) ($filters['q'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                placeholder="N° commande ou statut"
                data-search-debounce
            >
        </div>

        <div class="order-field">
            <label for="order-status">Statut</label>
            <select id="order-status" name="status" data-submit-change>
                <option value="">Tous les statuts</option>

                <?php foreach ($statuts as $value => $label): ?>
                    <option
                        value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"
                        <?= ($filters['status'] ?? '') === $value ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="order-field">
            <label for="date-from">Du</label>
            <input
                type="date"
                id="date-from"
                name="date_from"
                value="<?= htmlspecialchars((string) ($filters['date_from'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                data-submit-change
            >
        </div>

        <div class="order-field">
            <label for="date-to">Au</label>
            <input
                type="date"
                id="date-to"
                name="date_to"
                value="<?= htmlspecialchars((string) ($filters['date_to'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                data-submit-change
            >
        </div>

        <input type="hidden" name="sort"
               value="<?= htmlspecialchars((string) ($sort ?? 'date'), ENT_QUOTES, 'UTF-8') ?>">

        <input type="hidden" name="direction"
               value="<?= htmlspecialchars((string) ($direction ?? 'desc'), ENT_QUOTES, 'UTF-8') ?>">

        <div class="order-filter-actions">
            <button type="submit" class="orders-button">
                Rechercher
            </button>

            <a href="<?= htmlspecialchars($resetUrl ?? '/accueil/mes-commandes', ENT_QUOTES, 'UTF-8') ?>"
               class="orders-reset">
                Réinitialiser
            </a>
        </div>
    </form>

    <?php if (
        empty($commandes)
        && empty($filters['q'])
        && empty($filters['status'])
        && empty($filters['date_from'])
        && empty($filters['date_to'])
    ): ?>

        <section class="orders-empty">
            <div class="orders-empty-icon">🛍️</div>
            <h2>Aucune commande pour le moment</h2>
            <p>Vous n'avez pas encore passé de commande.</p>
            <a href="/accueil" class="orders-button">
                Découvrir les produits
            </a>
        </section>

    <?php elseif (!empty($commandes)): ?>

        <div class="orders-summary">
            <span>Historique des commandes</span>
            <span class="orders-count">
                <?= count($commandes) ?> commande(s)
            </span>
        </div>

        <div class="orders-table-wrapper">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>
                            <a href="<?= htmlspecialchars($sortLinks['id'], ENT_QUOTES, 'UTF-8') ?>">
                                N° commande ↕
                            </a>
                        </th>

                        <th>
                            <a href="<?= htmlspecialchars($sortLinks['date'], ENT_QUOTES, 'UTF-8') ?>">
                                Date ↕
                            </a>
                        </th>

                        <th>
                            <a href="<?= htmlspecialchars($sortLinks['montant'], ENT_QUOTES, 'UTF-8') ?>">
                                Montant total ↕
                            </a>
                        </th>

                        <th>
                            <a href="<?= htmlspecialchars($sortLinks['statut'], ENT_QUOTES, 'UTF-8') ?>">
                                Statut ↕
                            </a>
                        </th>

                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($commandes as $commande): ?>
                        <?php
                        $statut = (string) $commande['statut'];
                        $statutLabel = $statuts[$statut] ?? ucfirst(str_replace('_', ' ', $statut));
                        $statutClass = $classesStatut[$statut] ?? 'status-default';
                        ?>

                        <tr>
                            <td data-label="N° commande">
                                <strong class="order-number">
                                    #<?= (int) $commande['id'] ?>
                                </strong>
                            </td>

                            <td data-label="Date">
                                <?= htmlspecialchars((string) $commande['date_commande'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td data-label="Montant total">
                                <strong class="order-amount">
                                    <?= number_format((float) $commande['montant_total'], 0, ',', ' ') ?> Ar
                                </strong>
                            </td>

                            <td data-label="Statut">
                                <span class="order-status <?= $statutClass ?>">
                                    <?= htmlspecialchars($statutLabel, ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>

                            <td data-label="Actions">
                                <a href="/accueil/mes-commandes/<?= (int) $commande['id'] ?>"
                                   class="order-details">
                                    Voir les détails →
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php else: ?>

        <section class="orders-empty">
            <div class="orders-empty-icon">🔎</div>
            <h2>Aucune commande trouvée</h2>
            <p>Aucune commande ne correspond à votre recherche ou à vos filtres.</p>
            <a href="/accueil/mes-commandes" class="orders-button">
                Voir toutes les commandes
            </a>
        </section>

    <?php endif; ?>

</div>

<script src="/js/list-search.js" nonce="<?= htmlspecialchars($nonce ?? '', ENT_QUOTES, 'UTF-8') ?>" defer></script>

