<?php
/** @var bool $canCancel */
/** @var string $csrfToken */
?>
<h1>Détails de la commande #<?= htmlspecialchars((string)$commande['id']) ?></h1>

<h2>Informations de la commande</h2>

<table border="1">
    <tr>
        <th>Identifiant du client</th>
        <td><?= htmlspecialchars((string)$commande['utilisateur_id']) ?></td>
    </tr>
    <tr>
        <th>Date de commande</th>
        <td><?= htmlspecialchars($commande['date_commande']) ?></td>
    </tr>
    <tr>
        <th>Statut</th>
        <td><?= htmlspecialchars($commande['statut']) ?></td>
    </tr>
    <tr>
        <th>Montant total</th>
        <td><?= number_format((float)$commande['montant_total'], 0, ',', ' ') ?> Ar</td>
    </tr>
</table>

<?php if (($canCancel ?? false) && $commande['statut'] === 'en_attente'): ?>
    <h2>Actions</h2>
    <form action="/commandes/<?= (int) $commande['id'] ?>/annuler" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Annuler cette commande</button>
    </form>
<?php endif; ?>

<h2>Lignes de commande</h2>

<?php if (empty($lignes)): ?>
    <p>Cette commande ne contient aucune ligne.</p>
<?php else: ?>

    <table border="1">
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
                    <td><?= htmlspecialchars((string)$ligne['id']) ?></td>
                    <td><?= htmlspecialchars($ligne['nom_produit']) ?></td>
                    <td><?= htmlspecialchars($ligne['reference_produit']) ?></td>
                    <td><?= htmlspecialchars((string)$ligne['quantite']) ?></td>
                    <td><?= number_format((float)$ligne['prix_unitaire'], 0, ',', ' ') ?> Ar</td>
                    <td><?= number_format((float)$ligne['sous_total'], 0, ',', ' ') ?> Ar</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>

<p>
    <a href="<?= htmlspecialchars($back_url ?? '/commandes', ENT_QUOTES, 'UTF-8') ?>">Retour à la liste des commandes</a>
</p>
