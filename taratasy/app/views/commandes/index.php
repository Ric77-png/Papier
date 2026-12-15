<h1>Liste des commandes</h1>

<?php
/** @var array<string, mixed> $filters */
/** @var array<string, string> $sortLinks */
/** @var array<string, string|null> $pagination */
/** @var array<int, array<string, mixed>> $categories */
/** @var int $page */
/** @var int $totalPages */
?>
<form method="GET" action="/commandes" data-list-search style="margin-bottom: 16px;">
    <label>Rechercher une commande ou un client
        <input type="search" name="q" value="<?= htmlspecialchars((string) ($filters['q'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="N° commande, nom, prénom, e-mail" data-search-debounce>
    </label>
    <label>Statut
        <select name="status" data-submit-change>
            <option value="">Tous</option>
            <?php foreach (['en_attente' => 'En attente', 'validee' => 'Validée', 'en_preparation' => 'En préparation', 'terminee' => 'Terminée', 'annulee' => 'Annulée'] as $value => $label): ?>
                <option value="<?= $value ?>" <?= ($filters['status'] ?? '') === $value ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Du
        <input type="date" name="date_from" value="<?= htmlspecialchars((string) ($filters['date_from'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" data-submit-change>
    </label>
    <label>Au
        <input type="date" name="date_to" value="<?= htmlspecialchars((string) ($filters['date_to'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" data-submit-change>
    </label>
    <label>Catégorie de produit
        <select name="category" data-submit-change>
            <option value="">Toutes</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>" <?= (string) ($filters['category'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>><?= htmlspecialchars((string) $category['nom'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <input type="hidden" name="sort" value="<?= htmlspecialchars((string) ($sort ?? 'date'), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="direction" value="<?= htmlspecialchars((string) ($direction ?? 'desc'), ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit">Rechercher / filtrer</button>
    <a href="<?= htmlspecialchars($resetUrl ?? '/commandes', ENT_QUOTES, 'UTF-8') ?>">Réinitialiser</a>
</form>

<table border="1">
    <thead>
        <tr>
            <th><a href="<?= htmlspecialchars($sortLinks['id'], ENT_QUOTES, 'UTF-8') ?>">ID ↕</a></th>
            <th><a href="<?= htmlspecialchars($sortLinks['client'], ENT_QUOTES, 'UTF-8') ?>">Client ↕</a></th>
            <th><a href="<?= htmlspecialchars($sortLinks['date'], ENT_QUOTES, 'UTF-8') ?>">Date de la commande ↕</a></th>
            <th><a href="<?= htmlspecialchars($sortLinks['montant'], ENT_QUOTES, 'UTF-8') ?>">Montant total ↕</a></th>
            <th><a href="<?= htmlspecialchars($sortLinks['statut'], ENT_QUOTES, 'UTF-8') ?>">Statut ↕</a></th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($commandes)): ?>
            <tr><td colspan="6">Aucune commande ne correspond à votre recherche ou à vos filtres.</td></tr>
        <?php endif; ?>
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
    <?php if ($pagination['previous'] !== null): ?>
        <a href="<?= htmlspecialchars($pagination['previous'], ENT_QUOTES, 'UTF-8') ?>">Précédent</a>
    <?php endif; ?>
    <span>Page <?= $page ?> / <?= $totalPages ?></span>
    <?php if ($pagination['next'] !== null): ?>
        <a href="<?= htmlspecialchars($pagination['next'], ENT_QUOTES, 'UTF-8') ?>">Suivant</a>
    <?php endif; ?>
</div>
<script src="/js/list-search.js" defer></script>

