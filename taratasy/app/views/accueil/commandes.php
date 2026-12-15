<h1>Mes commandes</h1>

<?php if (empty($commandes)): ?>

    <p>Vous n'avez pas encore passé de commande.</p>

<?php else: ?>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Montant total</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($commandes as $commande): ?>
                <tr>
                    <td><?= htmlspecialchars((string) $commande['id']) ?></td>

                    <td><?= htmlspecialchars($commande['date_commande']) ?></td>

                    <td>
                        <?= number_format((float) $commande['montant_total'], 0, ',', ' ') ?> Ar
                    </td>

                    <td><?= htmlspecialchars($commande['statut']) ?></td>

                    <td>
                        <a href="/accueil/mes-commandes/<?= (int) $commande['id'] ?>">
                            Voir les détails
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>

<p>
    <a href="/accueil">Retour aux produits</a>
</p>