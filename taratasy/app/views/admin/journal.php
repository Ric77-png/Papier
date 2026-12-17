
<?php
/** @var array $journal */
/** @var array $actions */
/** @var array $entites */
/** @var array $filters */
/** @var int $page */
/** @var int $totalPages */
/** @var int $total */

function journalEscape(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<link rel="stylesheet" href="/css/admin-catalog.css">
<link rel="stylesheet" href="/css/admin-journal.css">

<main class="admin-catalog-page admin-journal-page">

    <header class="admin-page-header">
        <div>
            <span class="admin-eyebrow">Sécurité et traçabilité</span>
            <h1>Journal d'activité</h1>
            <p>Consultez les actions réalisées sur la plateforme.</p>
        </div>

        <a class="admin-button admin-button-secondary"
           href="/admin/tableau-de-bord">
            Retour au tableau de bord
        </a>
    </header>

    <section class="journal-summary">
        <div>
            <span class="admin-eyebrow">Historique</span>
            <strong><?= $total ?></strong>
            <span>événement(s) enregistré(s)</span>
        </div>
    </section>

    <section class="journal-filters">
        <form method="GET" action="/admin/journal">

            <div class="journal-filter-fields">

                <div class="journal-field">
                    <label for="q">Recherche</label>
                    <input
                        type="search"
                        id="q"
                        name="q"
                        value="<?= journalEscape($filters['q']) ?>"
                        placeholder="Utilisateur, description, identifiant..."
                    >
                </div>

                <div class="journal-field">
                    <label for="action">Action</label>
                    <select id="action" name="action">
                        <option value="">Toutes les actions</option>

                        <?php foreach ($actions as $item): ?>
                            <option
                                value="<?= journalEscape($item['action']) ?>"
                                <?= $filters['action'] === $item['action'] ? 'selected' : '' ?>
                            >
                                <?= journalEscape($item['action']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="journal-field">
                    <label for="entite">Entité</label>
                    <select id="entite" name="entite">
                        <option value="">Toutes les entités</option>

                        <?php foreach ($entites as $item): ?>
                            <option
                                value="<?= journalEscape($item['entite']) ?>"
                                <?= $filters['entite'] === $item['entite'] ? 'selected' : '' ?>
                            >
                                <?= journalEscape($item['entite']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>

            <div class="journal-filter-actions">
                <button type="submit" class="admin-button admin-button-primary">
                    Filtrer
                </button>

                <a href="/admin/journal" class="admin-button admin-button-secondary">
                    Réinitialiser
                </a>
            </div>

        </form>
    </section>

    <section class="journal-table-section">

        <div class="dashboard-section-heading">
            <div>
                <span class="admin-eyebrow">Traçabilité</span>
                <h2>Événements enregistrés</h2>
            </div>
        </div>

        <?php if (empty($journal)): ?>

            <div class="dashboard-empty-state">
                <span aria-hidden="true">✿</span>
                <h3>Aucun événement trouvé</h3>
                <p>Essayez de modifier vos critères de recherche.</p>
            </div>

        <?php else: ?>

            <div class="admin-table-wrap">
                <table class="admin-table journal-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Utilisateur</th>
                            <th>Action</th>
                            <th>Entité</th>
                            <th>Description</th>
                            <th>Adresse IP</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($journal as $ligne): ?>
                            <tr>
                                <td>
                                    <?= journalEscape($ligne['date_action']) ?>
                                </td>

                                <td>
                                    <?php if (!empty($ligne['email'])): ?>
                                        <strong>
                                            <?= journalEscape(
                                                $ligne['prenom'] . ' ' . $ligne['nom']
                                            ) ?>
                                        </strong>
                                        <small>
                                            <?= journalEscape($ligne['email']) ?>
                                        </small>
                                    <?php else: ?>
                                        <span>Utilisateur supprimé ou système</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="journal-action">
                                        <?= journalEscape($ligne['action']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= journalEscape($ligne['entite']) ?>
                                    <?php if ($ligne['entite_id'] !== null): ?>
                                        #<?= (int) $ligne['entite_id'] ?>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= journalEscape($ligne['description']) ?>
                                </td>

                                <td>
                                    <?= journalEscape($ligne['adresse_ip'] ?: '—') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>

    </section>

    <?php if ($totalPages > 1): ?>

        <nav class="journal-pagination" aria-label="Pagination">

            <?php if ($page > 1): ?>
                <a href="?<?= http_build_query([
                    'page' => $page - 1,
                    'action' => $filters['action'],
                    'entite' => $filters['entite'],
                    'q' => $filters['q'],
                ]) ?>">
                    ← Précédent
                </a>
            <?php endif; ?>

            <span>Page <?= $page ?> / <?= $totalPages ?></span>

            <?php if ($page < $totalPages): ?>
                <a href="?<?= http_build_query([
                    'page' => $page + 1,
                    'action' => $filters['action'],
                    'entite' => $filters['entite'],
                    'q' => $filters['q'],
                ]) ?>">
                    Suivant →
                </a>
            <?php endif; ?>

        </nav>

    <?php endif; ?>

</main>
