
<?php
/** @var array $commandes */
?>

<link rel="stylesheet" href="/css/admin-catalog.css">

<main class="admin-catalog-page">
    <header class="admin-page-header">
        <div>
            <span class="admin-eyebrow">Administration · Suivi des ventes</span>
            <h1>Commandes en retard</h1>
            <p>Liste des commandes dont la date de livraison prévue est dépassée.</p>
        </div>

        <a class="admin-button admin-button-secondary" href="/admin/tableau-de-bord">
            ← Tableau de bord
        </a>
    </header>

    <section class="dashboard-orders-section">
        <div class="dashboard-section-heading">
            <div>
                <span class="admin-eyebrow">Attention requise</span>
                <h2>Suivi des livraisons</h2>
            </div>

            <span class="dashboard-order-count">
                <?= count($commandes) ?>
                commande<?= count($commandes) > 1 ? 's' : '' ?>
            </span>
        </div>

        <?php if (empty($commandes)): ?>
            <div class="dashboard-empty-state">
                <span aria-hidden="true">✓</span>
                <h3>Aucune commande en retard</h3>
                <p>Toutes les commandes respectent leur date de livraison prévue.</p>
            </div>
        <?php else: ?>
            <div class="admin-table-wrap">
                <table class="admin-table dashboard-orders-table">
                    <thead>
                        <tr>
                            <th>N° commande</th>
                            <th>Client</th>
                            <th>Date commande</th>
                            <th>Livraison prévue</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Détails</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($commandes as $commande): ?>
                            <tr>
                                <td>
                                    <strong class="dashboard-order-number">
                                        #<?= (int) $commande['id'] ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $commande['prenom'] . ' ' . $commande['nom'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($commande['date_commande'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars($commande['date_livraison_prevue'], ENT_QUOTES, 'UTF-8') ?>
                                    </strong>
                                </td>

                                <td>
                                    <strong class="dashboard-order-amount">
                                        <?= number_format((float) $commande['montant_total'], 0, ',', ' ') ?> Ar
                                    </strong>
                                </td>

                                <td>
                                    <span class="dashboard-order-status">
                                        <?= htmlspecialchars($commande['statut'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>

                                <td>
                                    <a
                                        class="dashboard-order-detail"
                                        href="/commandes/<?= (int) $commande['id'] ?>"
                                    >
                                        Voir la commande →
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
