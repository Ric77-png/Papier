<?php
/** @var bool $canCancel */
/** @var string $csrfToken */
?>
<link rel="stylesheet" href="/css/admin-catalog.css">

<main class="admin-catalog-page">
    <header class="admin-page-header">
        <div>
            <span class="admin-eyebrow">Administration · Ventes</span>
            <h1>Commande #<?= htmlspecialchars((string) $commande['id']) ?></h1>
            <p>Consultez les informations et les articles de cette commande.</p>
        </div>
        <a class="admin-button admin-button-secondary" href="<?= htmlspecialchars($back_url ?? '/commandes', ENT_QUOTES, 'UTF-8') ?>">← Liste des commandes</a>
    </header>

    <section class="admin-detail-card order-detail-card">
        <div class="revenue-section-title">
            <span class="admin-eyebrow">Récapitulatif</span>
            <h2>Informations de la commande</h2>
        </div>
        <dl class="admin-detail-grid">
            <div class="admin-detail-item">
                <dt>Identifiant du client</dt>
                <dd><?= htmlspecialchars((string) $commande['utilisateur_id']) ?></dd>
            </div>
            <div class="admin-detail-item">
                <dt>Date de commande</dt>
                <dd><?= htmlspecialchars($commande['date_commande']) ?></dd>
            </div>
            <div class="admin-detail-item">
                <dt>Statut</dt>
                <dd><span class="order-status-chip" data-status="<?= htmlspecialchars((string) $commande['statut'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($commande['statut']) ?></span></dd>
            </div>
            <div class="admin-detail-item">
                <dt>Montant total</dt>
                <dd class="order-total-value"><?= number_format((float) $commande['montant_total'], 0, ',', ' ') ?> Ar</dd>
            </div>
        </dl>
    </section>

    <?php if (($canCancel ?? false) && $commande['statut'] === 'en_attente'): ?>
        <section class="order-actions-card">
            <div>
                <span class="admin-eyebrow">Action disponible</span>
                <h2>Annuler cette commande</h2>
                <p>Cette action est possible tant que la commande est en attente.</p>
            </div>
            <form action="/commandes/<?= (int) $commande['id'] ?>/annuler" method="POST" data-confirm="Annuler cette commande ?">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <button class="admin-button admin-button-danger" type="submit">Annuler la commande</button>
            </form>
        </section>
    <?php endif; ?>

    <section class="order-lines-section">
        <div class="revenue-section-title">
            <span class="admin-eyebrow">Contenu de la commande</span>
            <h2>Lignes de commande</h2>
        </div>
        <?php if (empty($lignes)): ?>
            <div class="dashboard-empty-state">
                <span aria-hidden="true">✿</span>
                <h3>Commande sans article</h3>
                <p>Cette commande ne contient aucune ligne.</p>
            </div>
        <?php else: ?>
            <div class="admin-table-wrap">
                <table class="admin-table order-lines-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Produit</th>
                            <th>Référence</th>
                            <th>Quantité</th>
                            <th>Prix unitaire</th>
                            <th>Sous-total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lignes as $ligne): ?>
                            <tr>
                                <td><?= htmlspecialchars((string) $ligne['id']) ?></td>
                                <td><strong><?= htmlspecialchars($ligne['nom_produit']) ?></strong></td>
                                <td><?= htmlspecialchars($ligne['reference_produit'] ?? '-') ?></td>
                                <td><span class="order-quantity-chip"><?= htmlspecialchars((string) $ligne['quantite']) ?></span></td>
                                <td><?= number_format((float) $ligne['prix_unitaire'], 0, ',', ' ') ?> Ar</td>
                                <td><strong class="dashboard-order-amount"><?= number_format((float) $ligne['sous_total'], 0, ',', ' ') ?> Ar</strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>

<script src="/js/list-search.js" nonce="<?= htmlspecialchars($nonce ?? '', ENT_QUOTES, 'UTF-8') ?>" defer></script>
