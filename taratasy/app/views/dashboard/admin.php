<?php
/** @var array $commandes */
?>

<h1>Tableau de bord administrateur</h1>
<a href="/admin/chiffre-affaires">
    Consulter le chiffre d'affaires
</a>
<p>
    <a href="/admin/evolution-ca">
    Voir l'évolution du chiffre d'affaires
</a></p>
</p>
<p>
    <a href="/admin/commandes-en-attente">
    Consulter les commandes en attente
</a>
</p>

<p>
    <a href="/clients">Gérer les clients</a>
</p>
<p>
    <p>
    <a href="/profil">Mon profil</a>
</p>
</p>

<h2>Commandes du jour</h2>

<p>
    Nombre de commandes : <?= count($commandes) ?>
</p>


<?php if (empty($commandes)): ?>

    <p>Aucune commande aujourd'hui.</p>

<?php else: ?>

    <table border="1">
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
                    <td>#<?= (int) $commande['id'] ?></td>

                    <td>
                        <?= htmlspecialchars(
                            $commande['prenom_client'] . ' ' . $commande['nom_client'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($commande['date_commande'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= number_format((float) $commande['montant_total'], 0, ',', ' ') ?> Ar
                    </td>

                    <td>
                        <?= htmlspecialchars($commande['statut'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <a href="/commandes/<?= (int) $commande['id'] ?>">
                            Voir
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>