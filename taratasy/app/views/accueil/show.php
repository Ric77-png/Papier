
<?php
/** @var \flight\util\Collection $commande */
/** @var array<int, array<string, mixed>> $lignes */

$modifiable = $commande['statut'] === 'en_attente';
$commandeId = (int) $commande['id'];
?>

<h1>Détails de la commande #<?= htmlspecialchars((string) $commandeId, ENT_QUOTES, 'UTF-8') ?></h1>

<h2>Informations de la commande</h2>

<table border="1">
    <tbody>
        <tr>
            <th>Client</th>
            <td><?= htmlspecialchars((string) $commande['utilisateur_id'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>Date</th>
            <td><?= htmlspecialchars((string) $commande['date_commande'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>Statut</th>
            <td><?= htmlspecialchars((string) $commande['statut'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>Montant total</th>
            <td><?= number_format((float) $commande['montant_total'], 0, ',', ' ') ?> Ar</td>
        </tr>
    </tbody>
</table>

<h2>Produits commandés</h2>

<?php if (empty($lignes)): ?>
    <p>Cette commande ne contient aucun produit.</p>
<?php else: ?>
    <table border="1">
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
                    <td><?= htmlspecialchars((string) $ligne['nom_produit'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($ligne['reference_produit'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $ligne['quantite'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format((float) $ligne['prix_unitaire'], 0, ',', ' ') ?> Ar</td>
                    <td><?= number_format((float) $ligne['sous_total'], 0, ',', ' ') ?> Ar</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php if ($modifiable): ?>
    <h2>Actions</h2>

    <p>
        <a href="/accueil/mes-commandes/<?= $commandeId ?>/modifier">
            Modifier la commande
        </a>
    </p>

    <form
        action="/accueil/mes-commandes/<?= $commandeId ?>/annuler"
        method="POST"
        onsubmit="return confirm('Voulez-vous vraiment annuler cette commande ?');"
    >
        <button type="submit">Annuler la commande</button>
    </form>
<?php else: ?>
    <p>Cette commande n'est plus modifiable.</p>
<?php endif; ?>

<p>
    <a href="/accueil/mes-commandes">Retour à mes commandes</a>
</p>
