<h1>Mes commandes</h1>

<?php
/** @var array<string, mixed> $filters */
/** @var array<string, string> $sortLinks */
?>
<form method="GET" action="/accueil/mes-commandes" data-list-search style="margin-bottom: 16px;">
    <label>Rechercher une commande
        <input type="search" name="q" value="<?= htmlspecialchars((string) ($filters['q'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="N° commande ou statut" data-search-debounce>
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
    <input type="hidden" name="sort" value="<?= htmlspecialchars((string) ($sort ?? 'date'), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="direction" value="<?= htmlspecialchars((string) ($direction ?? 'desc'), ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit">Rechercher / filtrer</button>
    <a href="<?= htmlspecialchars($resetUrl ?? '/accueil/mes-commandes', ENT_QUOTES, 'UTF-8') ?>">Réinitialiser</a>
</form>

<?php if (empty($commandes) && empty($filters['q']) && empty($filters['status']) && empty($filters['date_from']) && empty($filters['date_to'])): ?>

    <p>Vous n'avez pas encore passé de commande.</p>

<?php elseif (!empty($commandes)): ?>

    <table border="1">
        <thead>
            <tr>
                <th><a href="<?= htmlspecialchars($sortLinks['id'], ENT_QUOTES, 'UTF-8') ?>">ID ↕</a></th>
                <th><a href="<?= htmlspecialchars($sortLinks['date'], ENT_QUOTES, 'UTF-8') ?>">Date ↕</a></th>
                <th><a href="<?= htmlspecialchars($sortLinks['montant'], ENT_QUOTES, 'UTF-8') ?>">Montant total ↕</a></th>
                <th><a href="<?= htmlspecialchars($sortLinks['statut'], ENT_QUOTES, 'UTF-8') ?>">Statut ↕</a></th>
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

<?php else: ?>
    <p>Aucune commande ne correspond à votre recherche ou à vos filtres.</p>

<?php endif; ?>

<p>
    <a href="/accueil">Retour aux produits</a>
</p>
<script src="/js/list-search.js" defer></script>