
<?php
/** @var array $commande */
/** @var array $lignes */
/** @var array $produits */

$commandeId = (int) $commande['id'];
?>

<h1>Modifier la commande #<?= $commandeId ?></h1>

<p>
    <a href="/accueil/mes-commandes/<?= $commandeId ?>">
        Retour aux détails de la commande
    </a>
</p>

<h2>Modifier les quantités</h2>

<?php if (empty($lignes)): ?>
    <p>Aucun produit dans cette commande.</p>
<?php else: ?>

    <form method="POST"
          action="/accueil/mes-commandes/<?= $commandeId ?>/modifier">

        <table border="1">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Stock disponible</th>
                    <th>Quantité</th>
                    <th>Sous-total actuel</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($lignes as $ligne): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($ligne['nom_produit'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= number_format((float) $ligne['prix_unitaire'], 0, ',', ' ') ?> Ar
                        </td>

                        <td>
                            <?= (int) $ligne['quantite_stock'] ?>
                        </td>

                        <td>
                            <input
                                type="number"
                                name="quantites[<?= (int) $ligne['id'] ?>]"
                                value="<?= (int) $ligne['quantite'] ?>"
                                min="1"
                                max="<?= (int) $ligne['quantite_stock'] ?>"
                                required
                            >
                        </td>

                        <td>
                            <?= number_format((float) $ligne['sous_total'], 0, ',', ' ') ?> Ar
                        </td>

                        <td>
                            <button
                                type="submit"
                                form="supprimer-<?= (int) $ligne['id'] ?>"
                                onclick="return confirm('Supprimer ce produit de la commande ?');"
                            >
                                Supprimer
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p>
            <button type="submit">Enregistrer les modifications</button>
        </p>
    </form>

    <?php foreach ($lignes as $ligne): ?>
        <form
            id="supprimer-<?= (int) $ligne['id'] ?>"
            method="POST"
            action="/accueil/mes-commandes/<?= $commandeId ?>/supprimer-ligne/<?= (int) $ligne['id'] ?>"
        ></form>
    <?php endforeach; ?>

<?php endif; ?>

<hr>

<h2>Ajouter un produit</h2>

<form
    method="POST"
    action="/accueil/mes-commandes/<?= $commandeId ?>/ajouter-produit"
>
    <p>
        <label for="produit_id">Produit :</label>

        <select name="produit_id" id="produit_id" required>
            <option value="">Choisir un produit</option>

            <?php foreach ($produits as $produit): ?>
                <?php if ((int) $produit['quantite_stock'] > 0): ?>
                    <option value="<?= (int) $produit['id'] ?>">
                        <?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>
                        - <?= number_format((float) $produit['prix'], 0, ',', ' ') ?> Ar
                        (Stock : <?= (int) $produit['quantite_stock'] ?>)
                    </option>
                <?php endif; ?>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        <label for="quantite">Quantité :</label>
        <input
            type="number"
            name="quantite"
            id="quantite"
            min="1"
            value="1"
            required
        >
    </p>

    <button type="submit">Ajouter à la commande</button>
</form>
