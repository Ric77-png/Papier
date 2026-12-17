<?php
/**
 * @var array<int, array<string, mixed>> $historique
 */
?>

<head>
    <link rel="stylesheet" href="/css/historique-commandes.css">
</head>

<div class="historique-page">

    <div class="historique-header">
        <div>
            <span class="historique-subtitle">SUIVI DES COMMANDES</span>
            <h1>Historique des statuts</h1>
            <p>Retrouvez toutes les modifications effectuées sur les commandes.</p>
        </div>

        <a href="/commandes" class="historique-back">
            ← Retour aux commandes
        </a>
    </div>

    <div class="historique-card">

        <form method="GET" action="/commandes/historique-statuts" class="historique-filtres">

            <div class="filtre-champ">
                <label for="statut">Statut</label>
                <select name="statut" id="statut">
                    <option value="">Tous les statuts</option>

                    <?php foreach ($statuts as $statut): ?>
                        <option value="<?= htmlspecialchars($statut) ?>" <?= ($filtres['statut'] ?? '') === $statut ? 'selected' : '' ?>
                            >
                            <?= htmlspecialchars(ucfirst(str_replace('_', ' ', $statut))) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filtre-champ">
                <label for="commande">N° commande</label>
                <input type="number" name="commande" id="commande" min="1" placeholder="Ex : 12"
                    value="<?= htmlspecialchars($filtres['commande'] ?? '') ?>">
            </div>

            <div class="filtre-champ">
                <label for="utilisateur">Utilisateur</label>
                <input type="text" name="utilisateur" id="utilisateur" placeholder="Nom ou prénom"
                    value="<?= htmlspecialchars($filtres['utilisateur'] ?? '') ?>">
            </div>

            <div class="filtre-champ">
                <label for="date_debut">Du</label>
                <input type="date" name="date_debut" id="date_debut"
                    value="<?= htmlspecialchars($filtres['date_debut'] ?? '') ?>">
            </div>

            <div class="filtre-champ">
                <label for="date_fin">Au</label>
                <input type="date" name="date_fin" id="date_fin"
                    value="<?= htmlspecialchars($filtres['date_fin'] ?? '') ?>">
            </div>

            <div class="filtre-actions">
                <button type="submit" class="historique-filtrer">
                    Filtrer
                </button>

                <a href="/commandes/historique-statuts" class="historique-reset">
                    Réinitialiser
                </a>
            </div>

        </form>


        <div class="historique-card-header">
            <div>
                <h2>Journal des modifications</h2>
                <p>
                    <?= count($historique) ?>
                    modification(s) enregistrée(s)
                </p>
            </div>
            <span class="historique-icon">📋</span>
        </div>

        <?php if (empty($historique)): ?>

            <div class="historique-empty">
                <span>📝</span>
                <h3>Aucun historique disponible</h3>
                <p>
                    Les changements de statut des commandes
                    apparaîtront ici.
                </p>
            </div>

        <?php else: ?>

            <div class="historique-table-wrapper">
                <table class="historique-table">
                    <thead>
                        <tr>
                            <th>Commande</th>
                            <th>Ancien statut</th>
                            <th>Nouveau statut</th>
                            <th>Utilisateur</th>
                            <th>Date du changement</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($historique as $ligne): ?>
                            <tr>
                                <td>
                                    <strong>
                                        #<?= (int) $ligne['commande_id'] ?>
                                    </strong>
                                </td>

                                <td>
                                    <?php if ($ligne['ancien_statut'] === null): ?>
                                        <span class="historique-initial">
                                            Création
                                        </span>
                                    <?php else: ?>
                                        <span class="statut-badge statut-ancien">
                                            <?= htmlspecialchars(
                                                ucfirst(str_replace('_', ' ', $ligne['ancien_statut'])),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="statut-badge statut-nouveau">
                                        <?= htmlspecialchars(
                                            ucfirst(str_replace('_', ' ', $ligne['nouveau_statut'])),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $ligne['utilisateur'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        date(
                                            'd/m/Y à H:i',
                                            strtotime($ligne['date_changement'])
                                        ),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>

    </div>
</div>

<link rel="stylesheet" href="/css/historique-commandes.css">