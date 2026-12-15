<h1>Liste des clients</h1>

<a href="/clients/create">+ Nouveau client</a>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($clients as $client): ?>
            <tr>
                <td><?= htmlspecialchars($client['id']) ?></td>
                <td><?= htmlspecialchars($client['nom']) ?></td>
                <td><?= htmlspecialchars($client['prenom']) ?></td>
                <td><?= htmlspecialchars($client['email']) ?></td>
                <td>
                    <a href="/clients/<?= $client['id'] ?>">Voir</a>
                    <a href="/clients/<?= $client['id'] ?>/edit">Modifier</a>
                    <form method="POST" action="/clients/<?= $client['id'] ?>/delete" style="display:inline;"
                        onsubmit="return confirm('Supprimer ce client ?');">
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <form method="POST" action="/logout">
            <button type="submit">Se déconnecter</button>
        </form>
        <a href="/commandes">Voir les commandes</a>
    </tbody>
</table>

<!-- Pagination -->
<div>
    <?php if ($page > 1): ?>
        <a href="/clients?page=<?= $page - 1 ?>">Précédent</a>
    <?php endif; ?>
    <span>Page <?= $page ?> / <?= $totalPages ?></span>
    <?php if ($page < $totalPages): ?>
        <a href="/clients?page=<?= $page + 1 ?>">Suivant</a>
    <?php endif; ?>

     <a href="/products">Voir les produits</a>
     <a href="/categories">Voir les categories</a>
</div>

<!-- suppression définitive -->
<div>
<?php if (($_SESSION['role'] ?? '') === 'administrateur'): ?>
    <form method="POST" action="/clients/<?= $client['id'] ?>/force-delete" style="display:inline;"
          onsubmit="return confirm('Supprimer DÉFINITIVEMENT ce client ? Cette action est irréversible.');">
        <button type="submit" style="color:red;">Supprimer définitivement</button>
    </form>
<?php endif; ?>
</div>