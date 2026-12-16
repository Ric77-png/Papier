<link rel="stylesheet" href="/css/admin-catalog.css">

<main class="admin-catalog-page">
    <header class="admin-page-header">
        <div>
            <span class="admin-eyebrow">Administration · Suivi des ventes</span>
            <h1>Commandes en attente</h1>
            <p>Les commandes qui nécessitent encore un traitement.</p>
        </div>
        <a class="admin-button admin-button-secondary" href="/admin/tableau-de-bord">← Tableau de bord</a>
    </header>

    <div class="order-pending-summary">
        <span>Commandes à traiter</span>
        <strong><?= count($commandes) ?></strong>
    </div>

    <?php if (empty($commandes)): ?>
        <div class="dashboard-empty-state">
            <span aria-hidden="true">✓</span>
            <h3>Aucune commande en attente</h3>
            <p>Tout est à jour pour le moment.</p>
        </div>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table order-pending-table">
                <thead>
                    <tr>
                        <th>N° commande</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Montant total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($commandes as $commande): ?>
                        <tr>
                            <td><strong class="dashboard-order-number">#<?= (int) $commande['id'] ?></strong></td>
                            <td><?= htmlspecialchars($commande['nom'] . ' ' . $commande['prenom']) ?></td>
                            <td><?= htmlspecialchars($commande['date_commande']) ?></td>
                            <td><strong class="dashboard-order-amount"><?= number_format((int) $commande['montant_total'], 0, ',', ' ') ?> Ar</strong></td>
                            <td><a class="dashboard-order-detail" href="/commandes/<?= (int) $commande['id'] ?>">Voir la commande →</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
