<h1>Liste des commandes</h1>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Identifiant du client</th>
            <th>Date de la commande</th>
            <th>Montant total</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($commandes as $commande): ?>
            <tr>
                <td><?= htmlspecialchars($commande['id']) ?></td>
                <td><?= htmlspecialchars($commande['nom_utilisateur']) ?></td>
                <td><?= htmlspecialchars($commande['date_commande']) ?></td>
                <td><?= htmlspecialchars($commande['montant_total']) ?></td>
                <td><?= htmlspecialchars($commande['statut']) ?></td>
                <td>
                    <a href="/commandes/<?= $commande['id'] ?>">Voir</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <form method="POST" action="/logout">
            <button type="submit">Se déconnecter</button>
        </form>
    </tbody>
</table>

<!-- Pagination -->
<div>
    <a href="/commandes/create">Créer une commande</a>

    <?php if ($page > 1): ?>
        <a href="/commandes?page=<?= $page - 1 ?>">Précédent</a>
    <?php endif; ?>
    <span>Page <?= $page ?> / <?= $totalPages ?></span>
    <?php if ($page < $totalPages): ?>
        <a href="/commandes?page=<?= $page + 1 ?>">Suivant</a>
    <?php endif; ?>
</div>

