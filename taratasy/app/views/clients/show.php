<link rel="stylesheet" href="/css/admin-catalog.css">

<main class="admin-catalog-page">
    <header class="admin-page-header">
        <div>
            <span class="admin-eyebrow">Administration · Comptes</span>
            <h1>Détail du client</h1>
            <p>Consultez les coordonnées de ce compte client.</p>
        </div>
        <a class="admin-button" href="/clients/<?= $client['id'] ?>/edit">Modifier le client</a>
    </header>

    <section class="admin-detail-card">
        <dl class="admin-detail-grid">
            <div class="admin-detail-item">
                <dt>ID client</dt>
                <dd><?= htmlspecialchars((string) $client['id']) ?></dd>
            </div>
            <div class="admin-detail-item">
                <dt>Nom</dt>
                <dd><?= htmlspecialchars($client['nom']) ?></dd>
            </div>
            <div class="admin-detail-item">
                <dt>Prénom</dt>
                <dd><?= htmlspecialchars($client['prenom']) ?></dd>
            </div>
            <div class="admin-detail-item">
                <dt>E-mail</dt>
                <dd><?= htmlspecialchars($client['email']) ?></dd>
            </div>
            <div class="admin-detail-item">
                <dt>Téléphone</dt>
                <dd><?= htmlspecialchars($client['telephone'] ?? '-') ?></dd>
            </div>
        </dl>
    </section>

    <a class="admin-back-link" href="/clients">← Retour à la liste des clients</a>
</main>