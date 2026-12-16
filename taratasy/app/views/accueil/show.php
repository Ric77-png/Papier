<?php
/** @var \flight\util\Collection $commande */
/** @var array<int, array<string, mixed>> $lignes */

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

$statut = (string) $commande['statut'];
$statutLabel = $statuts[$statut] ?? ucfirst(str_replace('_', ' ', $statut));
$statutClass = $classesStatut[$statut] ?? 'status-default';

$modifiable = $statut === 'en_attente';
$commandeId = (int) $commande['id'];
?>

<head>
    <title>Commande #<?= $commandeId ?> - ITARATASY</title>
    <meta name="description"
          content="Consultez les détails de votre commande ITARATASY.">
    <link rel="stylesheet" href="/css/detail-commande.css">
</head>

<div class="order-detail-page">

    <!-- EN-TÊTE -->
    <header class="detail-header">
        <div>
            <span class="detail-eyebrow">✿ VOTRE CARNET DE COMMANDES</span>
            <h1>Ma commande</h1>
            <p>Retrouvez le récapitulatif de votre achat.</p>
        </div>

        <a href="/accueil/mes-commandes" class="detail-back">
            ← Mes commandes
        </a>
    </header>

    <!-- IDENTITÉ DE LA COMMANDE -->
    <section class="order-ticket">

        <div class="ticket-top">
            <div>
                <span class="ticket-label">COMMANDE N°</span>
                <h2>#<?= $commandeId ?></h2>
            </div>

            <span class="detail-status <?= $statutClass ?>">
                <?= htmlspecialchars($statutLabel, ENT_QUOTES, 'UTF-8') ?>
            </span>
        </div>

        <div class="ticket-divider">
            <span></span>
            <span>✦</span>
            <span></span>
        </div>

        <div class="ticket-infos">

            <div class="ticket-info">
                <span>Client</span>
                <strong>
                    <?= htmlspecialchars((string) $commande['utilisateur_id'], ENT_QUOTES, 'UTF-8') ?>
                </strong>
            </div>

            <div class="ticket-info">
                <span>Date de commande</span>
                <strong>
                    <?= htmlspecialchars((string) $commande['date_commande'], ENT_QUOTES, 'UTF-8') ?>
                </strong>
            </div>

            <div class="ticket-info ticket-total">
                <span>Montant total</span>
                <strong>
                    <?= number_format((float) $commande['montant_total'], 0, ',', ' ') ?> Ar
                </strong>
            </div>

        </div>
    </section>

    <!-- PRODUITS -->
    <section class="detail-products">

        <div class="detail-section-heading">
            <div>
                <span class="detail-eyebrow">VOTRE SÉLECTION</span>
                <h2>Produits commandés</h2>
            </div>

            <span class="product-line-count">
                <?= count($lignes) ?> article(s)
            </span>
        </div>

        <?php if (empty($lignes)): ?>

            <div class="detail-empty">
                <span>📒</span>
                <h3>Aucun produit</h3>
                <p>Cette commande ne contient aucun produit.</p>
            </div>

        <?php else: ?>

            <div class="detail-table-wrapper">
                <table class="detail-table">
                    <thead>
                        <tr>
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
                                <td data-label="Produit">
                                    <strong class="detail-product-name">
                                        <?= htmlspecialchars((string) $ligne['nom_produit'], ENT_QUOTES, 'UTF-8') ?>
                                    </strong>
                                </td>

                                <td data-label="Référence">
                                    <?= htmlspecialchars((string) ($ligne['reference_produit'] ?? '-'), ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td data-label="Quantité">
                                    <span class="quantity-badge">
                                        × <?= (int) $ligne['quantite'] ?>
                                    </span>
                                </td>

                                <td data-label="Prix unitaire">
                                    <?= number_format((float) $ligne['prix_unitaire'], 0, ',', ' ') ?> Ar
                                </td>

                                <td data-label="Sous-total">
                                    <strong class="detail-subtotal">
                                        <?= number_format((float) $ligne['sous_total'], 0, ',', ' ') ?> Ar
                                    </strong>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="detail-total-card">
                <span>Total de la commande</span>
                <strong>
                    <?= number_format((float) $commande['montant_total'], 0, ',', ' ') ?> Ar
                </strong>
            </div>

        <?php endif; ?>

    </section>

    <!-- ACTIONS -->
    <section class="detail-actions">

        <div class="actions-heading">
            <span class="detail-eyebrow">GESTION DE LA COMMANDE</span>
            <h2>Que souhaitez-vous faire ?</h2>
        </div>

        <?php if ($modifiable): ?>

            <div class="actions-content">

                <a href="/accueil/mes-commandes/<?= $commandeId ?>/modifier"
                   class="detail-edit-button">
                    ✎ Modifier ma commande
                </a>

                <form
                    action="/accueil/mes-commandes/<?= $commandeId ?>/annuler"
                    method="POST"
                    class="cancel-order-form"
                    data-confirm="Voulez-vous vraiment annuler cette commande ?"
                >
                    <button type="submit" class="detail-cancel-button">
                        Annuler ma commande
                    </button>
                </form>

            </div>

            <p class="action-note">
                Vous pouvez modifier ou annuler cette commande tant qu'elle est en attente.
            </p>

        <?php else: ?>

            <div class="order-locked">
                <span>🔒</span>
                <p>
                    Cette commande n'est plus modifiable car son statut est
                    <strong><?= htmlspecialchars($statutLabel, ENT_QUOTES, 'UTF-8') ?></strong>.
                </p>
            </div>

        <?php endif; ?>

    </section>

    <div class="detail-footer">
        <a href="/accueil/mes-commandes">
            ← Retour à la liste de mes commandes
        </a>
    </div>

</div>

<script src="/js/list-search.js" nonce="<?= htmlspecialchars($nonce ?? '', ENT_QUOTES, 'UTF-8') ?>" defer></script>
