<h1>Liste des clients</h1>
<?php if (($user_role ?? '') === 'administrateur'): ?>
    <a href="/admin/tableau-de-bord">← Retour au tableau de bord</a>
<?php endif; ?>

<a href="/clients/create">+ Nouveau client</a>

<?php
/** @var array<string, mixed> $filters */
/** @var array<string, string> $sortLinks */
/** @var array<string, string|null> $pagination */
/** @var int $page */
/** @var int $totalPages */
?>
<form method="GET" action="/clients" data-list-search style="margin-top: 16px;">
    <label>Rechercher un client
        <input type="search" name="q" value="<?= htmlspecialchars((string) ($filters['q'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="Nom, prénom, e-mail, téléphone" data-search-debounce>
    </label>
    <label>Créé à partir du
        <input type="date" name="date_from" value="<?= htmlspecialchars((string) ($filters['date_from'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" data-submit-change>
    </label>
    <label>Jusqu'au
        <input type="date" name="date_to" value="<?= htmlspecialchars((string) ($filters['date_to'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" data-submit-change>
    </label>
    <input type="hidden" name="sort" value="<?= htmlspecialchars((string) ($sort ?? 'nom'), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="direction" value="<?= htmlspecialchars((string) ($direction ?? 'asc'), ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit">Rechercher / filtrer</button>
    <a href="<?= htmlspecialchars($resetUrl ?? '/clients', ENT_QUOTES, 'UTF-8') ?>">Réinitialiser</a>
</form>

<table border="1">
    <thead>
        <tr>
            <th><a href="<?= htmlspecialchars($sortLinks['id'], ENT_QUOTES, 'UTF-8') ?>">ID ↕</a></th>
            <th><a href="<?= htmlspecialchars($sortLinks['nom'], ENT_QUOTES, 'UTF-8') ?>">Nom ↕</a></th>
            <th><a href="<?= htmlspecialchars($sortLinks['prenom'], ENT_QUOTES, 'UTF-8') ?>">Prénom ↕</a></th>
            <th><a href="<?= htmlspecialchars($sortLinks['email'], ENT_QUOTES, 'UTF-8') ?>">Email ↕</a></th>
            <th><a href="<?= htmlspecialchars($sortLinks['date'], ENT_QUOTES, 'UTF-8') ?>">Créé le ↕</a></th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($clients)): ?>
            <tr><td colspan="6">Aucun client ne correspond à votre recherche ou à vos filtres.</td></tr>
        <?php endif; ?>
        <?php foreach ($clients as $client): ?>
            <tr>
                <td><?= htmlspecialchars($client['id']) ?></td>
                <td><?= htmlspecialchars($client['nom']) ?></td>
                <td><?= htmlspecialchars($client['prenom']) ?></td>
                <td><?= htmlspecialchars($client['email']) ?></td>
                <td><?= htmlspecialchars((string) $client['date_creation']) ?></td>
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
    <?php if ($pagination['previous'] !== null): ?>
        <a href="<?= htmlspecialchars($pagination['previous'], ENT_QUOTES, 'UTF-8') ?>">Précédent</a>
    <?php endif; ?>
    <span>Page <?= $page ?> / <?= $totalPages ?></span>
    <?php if ($pagination['next'] !== null): ?>
        <a href="<?= htmlspecialchars($pagination['next'], ENT_QUOTES, 'UTF-8') ?>">Suivant</a>
    <?php endif; ?>

     <a href="/products">Voir les produits</a>
     <a href="/categories">Voir les categories</a>
</div>
<<<<<<< HEAD

<!-- suppression définitive -->
<div>
<?php if (($_SESSION['role'] ?? '') === 'administrateur'): ?>
    <form method="POST" action="/clients/<?= $client['id'] ?>/force-delete" style="display:inline;"
          onsubmit="return confirm('Supprimer DÉFINITIVEMENT ce client ? Cette action est irréversible.');">
        <button type="submit" style="color:red;">Supprimer définitivement</button>
    </form>
<?php endif; ?>
</div>
=======
<script src="/js/list-search.js" defer></script>
>>>>>>> 532724d01726520a873aa09995bb2e25c637ec12
