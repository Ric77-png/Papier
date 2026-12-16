<link rel="stylesheet" href="/css/admin-catalog.css">

<main class="admin-catalog-page revenue-page">
    <header class="admin-page-header">
        <div>
            <span class="admin-eyebrow">Administration · Analyse</span>
            <h1>Chiffre d'affaires</h1>
            <p>Suivez les ventes comptabilisées et leur évolution sur la période choisie.</p>
        </div>
        <a class="admin-button admin-button-secondary" href="/admin/tableau-de-bord">← Tableau de bord</a>
    </header>

    <section class="admin-filter-card revenue-filter-card">
        <div class="revenue-section-title">
            <span class="admin-eyebrow">Période d'analyse</span>
            <h2>Choisir une période</h2>
        </div>
        <form class="revenue-filter-form" method="GET" action="/admin/chiffre-affaires">
            <div class="admin-field">
                <label for="periode">Période</label>
                <select name="periode" id="periode" onchange="this.form.submit()">
                    <option value="jour" <?= $periode === 'jour' ? 'selected' : '' ?>>Aujourd'hui</option>
                    <option value="mois" <?= $periode === 'mois' ? 'selected' : '' ?>>Ce mois</option>
                    <option value="annee" <?= $periode === 'annee' ? 'selected' : '' ?>>Cette année</option>
                    <option value="tout" <?= $periode === 'tout' ? 'selected' : '' ?>>Toute la période</option>
                    <option value="personnalisee" <?= $periode === 'personnalisee' ? 'selected' : '' ?>>Période personnalisée</option>
                </select>
            </div>
            <div class="admin-field">
                <label for="date_debut">Date de début</label>
                <input type="date" name="date_debut" id="date_debut" value="<?= htmlspecialchars((string) $dateDebut, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="admin-field">
                <label for="date_fin">Date de fin</label>
                <input type="date" name="date_fin" id="date_fin" value="<?= htmlspecialchars((string) $dateFin, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="revenue-filter-submit">
                <button class="admin-button" type="submit">Appliquer les dates</button>
            </div>
        </form>
    </section>

    <section class="revenue-total-card" aria-label="Chiffre d'affaires de la période">
        <div>
            <span class="admin-eyebrow">Résultat de la période</span>
            <h2>Chiffre d'affaires comptabilisé</h2>
            <p>Commandes validées, en préparation ou terminées</p>
        </div>
        <strong><?= number_format((float) $total, 0, ',', ' ') ?> <span>Ar</span></strong>
    </section>

    <section class="revenue-section">
        <div class="revenue-section-title">
            <span class="admin-eyebrow">Détail des ventes</span>
            <h2>Historique des commandes comptabilisées</h2>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table revenue-orders-table">
                <thead>
                    <tr>
                        <th>N° commande</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Montant</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($commandes)): ?>
                        <tr><td class="admin-empty-cell" colspan="5">Aucune commande comptabilisée pour cette période.</td></tr>
                    <?php else: ?>
                        <?php foreach ($commandes as $commande): ?>
                            <tr>
                                <td><strong class="dashboard-order-number">#<?= htmlspecialchars((string) ($commande['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= htmlspecialchars(trim(($commande['nom'] ?? '') . ' ' . ($commande['prenom'] ?? '')), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($commande['date_commande'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="dashboard-order-status"><?= htmlspecialchars((string) ($commande['statut'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><strong class="dashboard-order-amount"><?= number_format((float) ($commande['montant_total'] ?? 0), 0, ',', ' ') ?> Ar</strong></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="revenue-section">
        <div class="revenue-section-title">
            <span class="admin-eyebrow">Tendance</span>
            <h2>Évolution du chiffre d'affaires</h2>
        </div>
        <div class="revenue-chart-card">
            <?php if (empty($evolution)): ?>
                <p class="revenue-chart-empty">Aucune donnée disponible pour afficher le graphique sur cette période.</p>
            <?php endif; ?>
            <div class="revenue-chart">
                <canvas id="graphiqueCA"></canvas>
            </div>
        </div>
    </section>
</main>

<script
    nonce="<?= htmlspecialchars($nonce, ENT_QUOTES, 'UTF-8') ?>"
    src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js">
</script>

<script nonce="<?= htmlspecialchars($nonce, ENT_QUOTES, 'UTF-8') ?>">
(() => {
    const donnees = <?= json_encode(
        $evolution ?? [],
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?: '[]' ?>;

    const canvas = document.getElementById('graphiqueCA');

    if (!canvas || !Array.isArray(donnees) || donnees.length === 0) {
        return;
    }

    if (typeof Chart === 'undefined') {
        console.error('Chart.js ne s’est pas chargé.');
        return;
    }

    const libelles = donnees.map(item => item.libelle ?? '');
    const montants = donnees.map(item => Number(item.montant ?? 0));

    if (!montants.every(Number.isFinite)) {
        console.error('Les montants contiennent des valeurs invalides.', donnees);
        return;
    }

    new Chart(canvas.getContext('2d'), {
        type: 'line',
        data: {
            labels: libelles,
            datasets: [{
                label: 'Chiffre d’affaires (Ar)',
                data: montants,
                borderColor: '#087F73',
                backgroundColor: 'rgba(54, 220, 200, 0.18)',
                borderWidth: 3,
                pointRadius: 4,
                pointHoverRadius: 7,
                pointBackgroundColor: '#FFF4A8',
                pointBorderColor: '#087F73',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index'
            },
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        color: '#173B4D',
                        font: { weight: 'bold' }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ' : ' +
                                new Intl.NumberFormat('fr-FR').format(context.parsed.y) +
                                ' Ar';
                        }
                    }
                }
            },
            scales: {
                x: {
                    ticks: { color: '#58717C' },
                    grid: { color: 'rgba(220, 232, 227, 0.6)' }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#58717C',
                        callback: function(value) {
                            return new Intl.NumberFormat('fr-FR').format(value) + ' Ar';
                        }
                    },
                    grid: { color: 'rgba(220, 232, 227, 0.6)' }
                }
            }
        }
    });
})();
</script>
