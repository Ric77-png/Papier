<h1>Détail du client</h1>

<p><strong>ID :</strong> <?= htmlspecialchars($client['id']) ?></p>
<p><strong>Nom :</strong> <?= htmlspecialchars($client['nom']) ?></p>
<p><strong>Prénom :</strong> <?= htmlspecialchars($client['prenom']) ?></p>
<p><strong>Email :</strong> <?= htmlspecialchars($client['email']) ?></p>
<p><strong>Téléphone :</strong> <?= htmlspecialchars($client['telephone'] ?? '-') ?></p>

<a href="/clients/<?= $client['id'] ?>/edit">Modifier</a>
<a href="/clients">Retour à la liste</a>