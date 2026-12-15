
<h1>Chiffre d'affaires</h1>

<a href="/admin/tableau-de-bord">← Retour au tableau de bord</a>

<h2>Choisir une période</h2>

<form method="GET" action="/admin/chiffre-affaires">
    <label for="periode">Période :</label>

    <select name="periode" id="periode" onchange="this.form.submit()">
        <option value="jour" <?= $periode === 'jour' ? 'selected' : '' ?>>
            Aujourd'hui
        </option>
        <option value="mois" <?= $periode === 'mois' ? 'selected' : '' ?>>
            Ce mois
        </option>
        <option value="annee" <?= $periode === 'annee' ? 'selected' : '' ?>>
            Cette année
        </option>
        <option value="tout" <?= $periode === 'tout' ? 'selected' : '' ?>>
            Toute la période
        </option>
        <option value="personnalisee" <?= $periode === 'personnalisee' ? 'selected' : '' ?>>
            Période personnalisée
        </option>
    </select>

    <div>
        <label for="date_debut">Date de début :</label>
        <input
            type="date"
            name="date_debut"
            id="date_debut"
            value="<?= htmlspecialchars((string) $dateDebut, ENT_QUOTES, 'UTF-8') ?>"
        >

        <label for="date_fin">Date de fin :</label>
        <input
            type="date"
            name="date_fin"
            id="date_fin"
            value="<?= htmlspecialchars((string) $dateFin, ENT_QUOTES, 'UTF-8') ?>"
        >
    </div>

    <button type="submit">Filtrer</button>
</form>

<h2>Résultat</h2>

<div class="statistique">
    <h3>Chiffre d'affaires de la période</h3>
    <p><?= number_format((float) $total, 0, ',', ' ') ?> Ar</p>
</div>

<h2>Historique des commandes comptabilisées</h2>

<table border="1">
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
            <tr>
                <td colspan="5">Aucune commande pour cette période.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($commandes as $commande): ?>
                <tr>
                    <td><?= htmlspecialchars((string) ($commande['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <?= htmlspecialchars(
                            trim(($commande['nom'] ?? '') . ' ' . ($commande['prenom'] ?? '')),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>
                    <td><?= htmlspecialchars((string) ($commande['date_commande'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($commande['statut'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format((float) ($commande['montant_total'] ?? 0), 0, ',', ' ') ?> Ar</td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<h2>Évolution du chiffre d'affaires</h2>

<div style="width: 100%; height: 380px; position: relative; margin: 20px 0;">
    <canvas id="graphiqueCA"></canvas>
</div>

<?php if (empty($evolution)): ?>
    <p>Aucune donnée disponible pour afficher le graphique sur cette période.</p>
<?php endif; ?>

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
                borderColor: '#4776d0',
                backgroundColor: 'rgba(71, 118, 208, 0.15)',
                borderWidth: 3,
                pointRadius: 4,
                pointHoverRadius: 7,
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
                    display: true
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
                y: {
                    beginAtZero: true,

                    ticks: {
                        callback: function(value) {
                            return new Intl.NumberFormat('fr-FR').format(value) + ' Ar';
                        }
                    }
                }
            }
        }
    });
})();
</script>
