<?php
/** @var array $commandes */
?>

<link rel="stylesheet" href="/css/admin-catalog.css">
<a>
    <form method="POST" action="/logout">
        <button class="admin-button admin-button-danger" type="submit">Se déconnecter</button>
    </form>
</a>
<main class="admin-catalog-page admin-dashboard-page">
    <header class="admin-page-header">
        <div>
            <span class="admin-eyebrow">Espace de gestion</span>
            <h1>Tableau de bord</h1>
            <p>Retrouvez rapidement les indicateurs et les outils de votre boutique.</p>
        </div>
        <a class="admin-button admin-button-secondary" href="/profil">Mon profil</a>
    </header>

    <?php if ($commandesEnRetard > 0): ?>
        <section class="dashboard-orders-section" role="alert">
            <div class="dashboard-section-heading">
                <div>
                    <span class="admin-eyebrow">Attention requise</span>
                    <h2>⚠ Commandes en retard</h2>
                    <p>
                        <?= $commandesEnRetard ?>
                        commande<?= $commandesEnRetard > 1 ? 's' : '' ?>
                        <?= $commandesEnRetard > 1 ? 'ont dépassé' : 'a dépassé' ?>
                        la date de livraison prévue.
                    </p>
                </div>

                <a class="admin-button admin-button-danger" href="/admin/commandes-en-retard">
                    Voir les commandes →
                </a>
            </div>
        </section>
    <?php endif; ?>

    <section class="dashboard-links" aria-label="Raccourcis d'administration">
        <a class="dashboard-link-card dashboard-link-sales" href="/admin/chiffre-affaires">
            <span class="dashboard-link-icon" aria-hidden="true">↗</span>
            <span class="dashboard-link-copy">
                <strong>Chiffre d'affaires</strong>
                <span>Consulter les résultats par période</span>
            </span>
            <span class="dashboard-link-arrow" aria-hidden="true">→</span>
        </a>

        <a class="dashboard-link-card dashboard-link-pending" href="/admin/commandes-en-attente">
            <span class="dashboard-link-icon" aria-hidden="true">◷</span>
            <span class="dashboard-link-copy">
                <strong>Commandes en attente</strong>
                <span>Voir les commandes à traiter</span>
            </span>
            <span class="dashboard-link-arrow" aria-hidden="true">→</span>
        </a>

        <a class="dashboard-link-card dashboard-link-sales" href="/admin/journal">
            <span class="dashboard-link-icon" aria-hidden="true">◷</span>
            <span class="dashboard-link-copy">
                <strong>Journal d'activité</strong>
                <span>Consulter l'historique des actions administratives</span>
            </span>
            <span class="dashboard-link-arrow" aria-hidden="true">→</span>
        </a>

        <a class="dashboard-link-card dashboard-link-clients" href="/clients">
            <span class="dashboard-link-icon" aria-hidden="true">♧</span>
            <span class="dashboard-link-copy">
                <strong>Gérer les clients</strong>
                <span>Consulter la liste des clients</span>
            </span>
            <span class="dashboard-link-arrow" aria-hidden="true">→</span>
        </a>
        <a class="dashboard-link-card dashboard-link-categories" href="/categories">
            <span class="dashboard-link-icon" aria-hidden="true">▤</span>
            <span class="dashboard-link-copy">
                <strong>Gérer les catégories</strong>
                <span>Organiser les familles de produits</span>
            </span>
            <span class="dashboard-link-arrow" aria-hidden="true">→</span>
        </a>
        <a class="dashboard-link-card dashboard-link-products" href="/products">
            <span class="dashboard-link-icon" aria-hidden="true">✎</span>
            <span class="dashboard-link-copy">
                <strong>Gérer les produits</strong>
                <span>Mettre à jour le catalogue et les stocks</span>
            </span>
            <span class="dashboard-link-arrow" aria-hidden="true">→</span>
        </a>
        <a class="dashboard-link-card dashboard-link-trash" href="/admin/corbeille">
            <span class="dashboard-link-icon" aria-hidden="true">▣</span>
            <span class="dashboard-link-copy">
                <strong>Corbeille</strong>
                <span>Restaurer ou supprimer les éléments archivés</span>
            </span>
            <span class="dashboard-link-arrow" aria-hidden="true">→</span>
        </a>
    </section>

    <section class="dashboard-orders-section">
        <div class="dashboard-section-heading">
            <div>
                <span class="admin-eyebrow">Suivi quotidien</span>
                <h2>Commandes du jour</h2>
            </div>
            <span class="dashboard-order-count">
                <?= count($commandes) ?> commande<?= count($commandes) > 1 ? 's' : '' ?>
            </span>
        </div>

        <?php if (empty($commandes)): ?>
            <div class="dashboard-empty-state">
                <span aria-hidden="true">✿</span>
                <h3>Aucune commande aujourd'hui</h3>
                <p>Les nouvelles commandes apparaîtront ici.</p>
            </div>
        <?php else: ?>
            <div class="admin-table-wrap">
                <table class="admin-table dashboard-orders-table">
                    <thead>
                        <tr>
                            <th>N° commande</th>
                            <th>Client</th>
                            <th>Date</th>
                            <th>Montant total</th>
                            <th>Statut</th>
                            <th>Détails</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandes as $commande): ?>
                            <tr>
                                <td><strong class="dashboard-order-number">#<?= (int) $commande['id'] ?></strong></td>
                                <td><?= htmlspecialchars(
                                    $commande['prenom_client'] . ' ' . $commande['nom_client'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?></td>
                                <td><?= htmlspecialchars($commande['date_commande'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><strong
                                        class="dashboard-order-amount"><?= number_format((float) $commande['montant_total'], 0, ',', ' ') ?>
                                        Ar</strong></td>
                                <td><span
                                        class="dashboard-order-status"><?= htmlspecialchars($commande['statut'], ENT_QUOTES, 'UTF-8') ?></span>
                                </td>
                                <td><a class="dashboard-order-detail" href="/commandes/<?= (int) $commande['id'] ?>">Voir la
                                        commande →</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>