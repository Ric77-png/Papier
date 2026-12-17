<link rel="stylesheet" href="/css/admin-catalog.css">

<main class="admin-catalog-page trash-page">
    <header class="admin-page-header">
        <div>
            <span class="admin-eyebrow">Administration · Récupération</span>
            <h1>Corbeille</h1>
            <p>Consultez les éléments supprimés, restaurez-les ou supprimez-les définitivement.</p>
        </div>
        <a class="admin-button admin-button-secondary" href="/admin/tableau-de-bord">← Tableau de bord</a>
    </header>

    <section class="trash-section">
        <div class="revenue-section-title">
            <span class="admin-eyebrow">Comptes</span>
            <h2>Clients supprimés <span class="trash-count"><?= count($clients) ?></span></h2>
        </div>
        <?php if (empty($clients)): ?>
            <div class="trash-empty-state">Aucun client dans la corbeille.</div>
        <?php else: ?>
            <div class="admin-table-wrap">
                <table class="admin-table trash-table">
                    <thead><tr><th>ID</th><th>Nom</th><th>Prénom</th><th>E-mail</th><th>Supprimé le</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($clients as $c): ?>
                            <tr>
                                <td><?= (int) $c['id'] ?></td>
                                <td><?= htmlspecialchars($c['nom']) ?></td>
                                <td><?= htmlspecialchars($c['prenom']) ?></td>
                                <td><?= htmlspecialchars($c['email']) ?></td>
                                <td><?= htmlspecialchars((string) $c['deleted_at']) ?></td>
                                <td><div class="admin-row-actions">
                                    <form method="POST" action="/admin/corbeille/client/<?= (int) $c['id'] ?>/restaurer">
                                        <button class="admin-button" type="submit">Restaurer</button>
                                    </form>
                                    <?php if (($user_role ?? '') === 'administrateur'): ?>
                                        <form method="POST" action="/admin/corbeille/client/<?= (int) $c['id'] ?>/supprimer" onsubmit="return confirm('Supprimer DÉFINITIVEMENT ce client ?');">
                                            <button class="admin-button admin-button-danger" type="submit">Supprimer définitivement</button>
                                        </form>
                                    <?php endif; ?>
                                </div></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="trash-section">
        <div class="revenue-section-title">
            <span class="admin-eyebrow">Catalogue</span>
            <h2>Produits supprimés <span class="trash-count"><?= count($produits) ?></span></h2>
        </div>
        <?php if (empty($produits)): ?>
            <div class="trash-empty-state">Aucun produit dans la corbeille.</div>
        <?php else: ?>
            <div class="admin-table-wrap">
                <table class="admin-table trash-table">
                    <thead><tr><th>ID</th><th>Nom</th><th>Référence</th><th>Supprimé le</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($produits as $p): ?>
                            <tr>
                                <td><?= (int) $p['id'] ?></td>
                                <td><?= htmlspecialchars($p['nom']) ?></td>
                                <td><?= htmlspecialchars($p['reference'] ?? '-') ?></td>
                                <td><?= htmlspecialchars((string) $p['deleted_at']) ?></td>
                                <td><div class="admin-row-actions">
                                    <form method="POST" action="/admin/corbeille/produit/<?= (int) $p['id'] ?>/restaurer">
                                        <button class="admin-button" type="submit">Restaurer</button>
                                    </form>
                                    <?php if (($user_role ?? '') === 'administrateur'): ?>
                                        <form method="POST" action="/admin/corbeille/produit/<?= (int) $p['id'] ?>/supprimer" onsubmit="return confirm('Supprimer DÉFINITIVEMENT ce produit ?');">
                                            <button class="admin-button admin-button-danger" type="submit">Supprimer définitivement</button>
                                        </form>
                                    <?php endif; ?>
                                </div></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="trash-section">
        <div class="revenue-section-title">
            <span class="admin-eyebrow">Catalogue</span>
            <h2>Catégories supprimées <span class="trash-count"><?= count($categories) ?></span></h2>
        </div>
        <?php if (empty($categories)): ?>
            <div class="trash-empty-state">Aucune catégorie dans la corbeille.</div>
        <?php else: ?>
            <div class="admin-table-wrap">
                <table class="admin-table trash-table">
                    <thead><tr><th>ID</th><th>Nom</th><th>Supprimé le</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td><?= (int) $cat['id'] ?></td>
                                <td><?= htmlspecialchars($cat['nom']) ?></td>
                                <td><?= htmlspecialchars((string) $cat['deleted_at']) ?></td>
                                <td><div class="admin-row-actions">
                                    <form method="POST" action="/admin/corbeille/categorie/<?= (int) $cat['id'] ?>/restaurer">
                                        <button class="admin-button" type="submit">Restaurer</button>
                                    </form>
                                    <?php if (($user_role ?? '') === 'administrateur'): ?>
                                        <form method="POST" action="/admin/corbeille/categorie/<?= (int) $cat['id'] ?>/supprimer" onsubmit="return confirm('Supprimer DÉFINITIVEMENT cette catégorie ?');">
                                            <button class="admin-button admin-button-danger" type="submit">Supprimer définitivement</button>
                                        </form>
                                    <?php endif; ?>
                                </div></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>