
<h1>Commandes en attente</h1>

<a href="/admin/tableau-de-bord">← Retour au tableau de bord</a>

<p>
    Nombre de commandes en attente :
    <strong><?= count($commandes) ?></strong>
</p>

<table border="1">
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
        <?php if (empty($commandes)): ?>
            <tr>
                <td colspan="5">Aucune commande en attente.</td>
            </tr>
        <?php endif; ?>

        <?php foreach ($commandes as $commande): ?>
            <tr>
                <td><?= htmlspecialchars((string) $commande['id']) ?></td>
                <td>
                    <?= htmlspecialchars($commande['nom'] . ' ' . $commande['prenom']) ?>
                </td>
                <td><?= htmlspecialchars($commande['date_commande']) ?></td>
                <td>
                    <?= number_format((int) $commande['montant_total'], 0, ',', ' ') ?> Ar
                </td>
                <td>
                    <a href="/commandes/<?= (int) $commande['id'] ?>">
                        Voir la commande
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
