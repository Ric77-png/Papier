<?php
/** @var array<string, mixed> $filters */
/** @var array<string, string> $sortLinks */
/** @var array<string, string|null> $pagination */
/** @var int $page */
/** @var int $totalPages */
?>
<link rel="stylesheet" href="/css/admin-catalog.css">

<main class="admin-catalog-page">
    <header class="admin-page-header">
        <div>
            <span class="admin-eyebrow">Administration · Comptes</span>
            <h1>Liste des clients</h1>
            <p>Consultez et gérez les comptes de vos clients.</p>
        </div>
        <a class="admin-button" href="/clients/create">+ Nouveau client</a>
    </header>

    <nav class="admin-page-actions" aria-label="Actions rapides">
        <?php if (($user_role ?? '') === 'administrateur'): ?>
            <a class="admin-button admin-button-secondary" href="/admin/tableau-de-bord">← Tableau de bord</a>
        <?php endif; ?>
        <a class="admin-button admin-button-secondary" href="/profil">Mon profil</a>
        <a class="admin-button admin-button-secondary" href="/commandes">Voir les commandes</a>
         <form method="POST" action="/logout">
            <button type="submit" class="action-link action-logout">
                Se déconnecter
            </button>
        </form>

    </nav>

    <section class="admin-filter-card">
        <form class="admin-filter-form" method="GET" action="/clients" data-list-search>
            <div class="admin-field">
                <label for="client-search">Rechercher un client</label>
                <input id="client-search" type="search" name="q"
                    value="<?= htmlspecialchars((string) ($filters['q'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Nom, prénom, e-mail, téléphone" data-search-debounce>
            </div>
            <div class="admin-field">
                <label for="client-date-from">Créé à partir du</label>
                <input id="client-date-from" type="date" name="date_from"
                    value="<?= htmlspecialchars((string) ($filters['date_from'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    data-submit-change>
            </div>
            <div class="admin-field">
                <label for="client-date-to">Jusqu'au</label>
                <input id="client-date-to" type="date" name="date_to"
                    value="<?= htmlspecialchars((string) ($filters['date_to'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    data-submit-change>
            </div>
            <input type="hidden" name="sort"
                value="<?= htmlspecialchars((string) ($sort ?? 'nom'), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="direction"
                value="<?= htmlspecialchars((string) ($direction ?? 'asc'), ENT_QUOTES, 'UTF-8') ?>">
            <div class="admin-filter-actions">
                <button class="admin-button" type="submit">Filtrer</button>
                <a class="admin-button admin-button-secondary"
                    href="<?= htmlspecialchars($resetUrl ?? '/clients', ENT_QUOTES, 'UTF-8') ?>">Réinitialiser</a>
            </div>
        </form>
    </section>

    <div class="admin-table-wrap">
        <table class="admin-table admin-client-table">
            <thead>
                <tr>
                    <th><a href="<?= htmlspecialchars($sortLinks['id'], ENT_QUOTES, 'UTF-8') ?>">ID ↕</a></th>
                    <th><a href="<?= htmlspecialchars($sortLinks['nom'], ENT_QUOTES, 'UTF-8') ?>">Nom ↕</a></th>
                    <th><a href="<?= htmlspecialchars($sortLinks['prenom'], ENT_QUOTES, 'UTF-8') ?>">Prénom ↕</a></th>
                    <th><a href="<?= htmlspecialchars($sortLinks['email'], ENT_QUOTES, 'UTF-8') ?>">E-mail ↕</a></th>
                    <th><a href="<?= htmlspecialchars($sortLinks['date'], ENT_QUOTES, 'UTF-8') ?>">Créé le ↕</a></th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($clients)): ?>
                    <tr>
                        <td class="admin-empty-cell" colspan="6">Aucun client ne correspond à votre recherche ou à vos
                            filtres.</td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $client['id']) ?></td>
                        <td><?= htmlspecialchars($client['nom']) ?></td>
                        <td><?= htmlspecialchars($client['prenom']) ?></td>
                        <td><?= htmlspecialchars($client['email']) ?></td>
                        <td><?= htmlspecialchars((string) $client['date_creation']) ?></td>
                        <td>
                            <div class="admin-row-actions">
                                <a href="/clients/<?= $client['id'] ?>">Voir</a>
                                <a href="/clients/<?= $client['id'] ?>/edit">Modifier</a>
                                <form method="POST" action="/clients/<?= $client['id'] ?>/delete"
                                    data-confirm="Supprimer ce client ?" data-confirm-pending="Suppression…">
                                    <button class="admin-button admin-button-danger" type="submit">Supprimer</button>
                                </form>
                                <?php if (($user_role ?? '') === 'administrateur'): ?>
                                    <form method="POST" action="/clients/<?= $client['id'] ?>/force-delete"
                                        data-confirm="Supprimer DÉFINITIVEMENT ce client ? Cette action est irréversible.">
                                        <button class="admin-button admin-button-danger" type="submit">Suppression
                                            définitive</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <nav class="admin-pagination" aria-label="Pagination des clients">
        <?php if ($pagination['previous'] !== null): ?>
            <a class="admin-button admin-button-secondary"
                href="<?= htmlspecialchars($pagination['previous'], ENT_QUOTES, 'UTF-8') ?>">← Précédent</a>
        <?php else: ?>
            <span></span>
        <?php endif; ?>
        <strong>Page <?= $page ?> / <?= $totalPages ?></strong>
        <?php if ($pagination['next'] !== null): ?>
            <a class="admin-button admin-button-secondary"
                href="<?= htmlspecialchars($pagination['next'], ENT_QUOTES, 'UTF-8') ?>">Suivant →</a>
        <?php else: ?>
            <span></span>
        <?php endif; ?>
    </nav>

    <script src="/js/list-search.js" nonce="<?= htmlspecialchars($nonce ?? '', ENT_QUOTES, 'UTF-8') ?>" defer></script>
</main>