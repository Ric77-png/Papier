<link rel="stylesheet" href="/css/admin-catalog.css">

<main class="admin-catalog-page">
    <header class="admin-page-header">
        <div>
            <span class="admin-eyebrow">Administration · Ventes</span>
            <h1>Nouvelle commande</h1>
            <p>Sélectionnez un client, un produit, la quantité et la date prévue de livraison.</p>
        </div>
        <a class="admin-button admin-button-secondary" href="/commandes">← Liste des commandes</a>
    </header>

    <section class="admin-form-card">
        <?php if (isset($errors['global'])): ?>
            <div class="admin-form-global-error" role="alert">
                <?= htmlspecialchars($errors['global']) ?>
            </div>
        <?php endif; ?>

        <form class="admin-form-grid" method="POST" action="/commandes" onsubmit="return submitForm(this);">

            <div class="admin-field admin-field-full">
                <label for="utilisateur_id">Client <span aria-hidden="true">*</span></label>
                <select id="utilisateur_id" name="utilisateur_id">
                    <option value="">-- Choisir un client --</option>
                    <?php foreach ($clients as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= (isset($old['utilisateur_id']) && $old['utilisateur_id'] == $c['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nom'] . ' ' . $c['prenom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['utilisateur_id'])): ?>
                    <span class="admin-field-error"><?= htmlspecialchars($errors['utilisateur_id']) ?></span>
                <?php endif; ?>
            </div>

            <div class="admin-field admin-field-full">
                <label for="produit_id">Produit <span aria-hidden="true">*</span></label>
                <select id="produit_id" name="produit_id">
                    <option value="">-- Choisir un produit --</option>
                    <?php foreach ($produits as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= (isset($old['produit_id']) && $old['produit_id'] == $p['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['nom']) ?> — <?= (int) $p['prix'] ?> Ar (stock :
                            <?= (int) $p['quantite_stock'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['produit_id'])): ?>
                    <span class="admin-field-error"><?= htmlspecialchars($errors['produit_id']) ?></span>
                <?php endif; ?>
            </div>

            <div class="admin-field">
                <label for="quantite">Quantité <span aria-hidden="true">*</span></label>
                <input type="number" id="quantite" name="quantite" min="1"
                    value="<?= htmlspecialchars($old['quantite'] ?? '1') ?>">
                <?php if (isset($errors['quantite'])): ?>
                    <span class="admin-field-error"><?= htmlspecialchars($errors['quantite']) ?></span>
                <?php endif; ?>
            </div>

            <div class="admin-field">
                <label for="date_livraison_prevue">
                    Date et heure de livraison prévue <span aria-hidden="true">*</span>
                </label>
                <input type="datetime-local" id="date_livraison_prevue" name="date_livraison_prevue"
                    value="<?= htmlspecialchars($old['date_livraison_prevue'] ?? '') ?>" required>
                <?php if (isset($errors['date_livraison_prevue'])): ?>
                    <span class="admin-field-error">
                        <?= htmlspecialchars($errors['date_livraison_prevue']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="admin-form-actions admin-field-full">
                <a class="admin-button admin-button-secondary" href="/commandes">Annuler</a>
                <button class="admin-button" type="submit" id="submit-btn">
                    Créer la commande
                </button>
            </div>
        </form>
    </section>

    <script nonce="<?= htmlspecialchars($nonce ?? '', ENT_QUOTES, 'UTF-8') ?>">
        function submitForm(form) {
            const btn = form.querySelector('#submit-btn');

            if (!form.reportValidity()) {
                return false;
            }

            btn.disabled = true;
            btn.innerText = 'Création...';

            setTimeout(function () {
                form.submit();
            }, 1000);

            return false;
        }
    </script>
</main>