# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | RAKOTONIMARO Roger Ricardo |
| ETU 1 (numéro étudiant du membre 1) | 4308 |
| Membre 2 (nom, prénom) | RAZAFINDRALAMBO Anjasoa Marcelle |
| ETU 2 (numéro étudiant du membre 2) | 4369 |
| Contexte choisi (gargote, papeterie, autre) | papeterie |
| Nom du projet | itaratasy |
| Adresse du dépôt Git | https://github.com/Ric77-png/Papier |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 3, partie 1 validée

- [x] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [x] Vérification de l'adresse e-mail fonctionnelle
- [x] Journal des actions sensibles consultable par l'administrateur
- [x] Historique des changements de statut visible dans le détail d'une commande
- [x] Les tests de sécurité de la partie 1 sont réussis

**Points de la partie 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | Terminé | … |
| 2 | Alertes du tableau de bord | Terminer | … |
| 3 | Préférences de l'utilisateur | À faire | … |
| 4 | Gestion de la perte de connexion | À faire | … |
| 5 | Contrôle qualité final | À faire | … |
| 6 | Jalon final du niveau 3 et démonstration | À faire | … |

---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (éléments dont `deleted_at` est rempli) | [X] | 17/12/26 | ETU 1 |
| Restauration d'un élément | [x] | 17/12/26 | ETU 1 |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x] | 17/12/26 | ETU 1 |
| Restauration et suppression définitive écrites dans le journal | [x] | 17/12/26 | ETU 1 |
| Règle appliquée aux données liées lors d'une restauration | [x] | 17/12/26 | ETU 1 |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**
Restaurer un client ne restaure pas ses commandes car chaque entité gère son propre deleted at.
…

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

Non , vider la corbeille automatiquement est inutile car le but de corbeille est de garder les informations supprimés accidentellement ou qq chose comme ca.

---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Alerte de stock bas, avec un seuil défini | [x] | 17-12-26 | ETU 2|
| Alerte de commandes en retard | [x] | 17-12-26 | ETU 2 |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x] | 17-12-26 | ETU 2 |
| Lien de chaque alerte vers la liste filtrée correspondante | [x] | 17-12-26 | ETU 2 |
| Calcul des alertes réalisé côté base de données | [x] | 17-12-26 | ETU 2 |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : valeur propre a chaque produit
- Critère d'une commande en retard : la date actuelle depasse la date de livraison prevue

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
 if (in_array($userRole, ['gestionnaire', 'administrateur'], true)) {
            $lowStockCount = (int) $this->db->fetchField(
                "SELECT COUNT(*)
                 FROM Produit p
                 JOIN Categorie c ON p.categorie_id = c.id
                 WHERE p.actif = 1
                   AND p.deleted_at IS NULL
                   AND c.deleted_at IS NULL
                   AND p.quantite_stock <= p.seuil_alerte"
            );
        }

        $query = $this->app->request()->query->getData();
        $q = ListQuery::text($query, 'q');
        $categoryId = ListQuery::text($query, 'category', 12);
        if ($categoryId !== '' && !ctype_digit($categoryId)) {
            $categoryId = '';
        }
        $status = ListQuery::text($query, 'status', 12);
        if (!in_array($status, ['', 'available', 'low'], true)) {
            $status = '';
        }
        $sortColumns = [
            'reference' => 'p.reference',
            'nom' => 'p.nom',
            'categorie' => 'c.nom',
            'prix' => 'p.prix',
            'stock' => 'p.quantite_stock',
        ];
        [$sort, $direction, $orderBy] = ListQuery::sort($query, $sortColumns, 'nom');
        $where = ['p.actif = 1', 'p.deleted_at IS NULL', 'c.deleted_at IS NULL'];
        $params = [];
        if ($q !== '') {
            $where[] = '(p.nom LIKE ? OR p.reference LIKE ? OR p.description LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like);
        }
        if ($categoryId !== '') {
            $where[] = 'p.categorie_id = ?';
            $params[] = $categoryId;
        }
        if ($status === 'low') {
            $where[] = 'p.quantite_stock <= p.seuil_alerte';
        } elseif ($status === 'available') {
            $where[] = 'p.quantite_stock > p.seuil_alerte';
        }
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma | [x] | 17-12-26 | ETU 2 |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [ ] | … | … |
| Activation et désactivation des notifications | [ ] | … | … |
| Préférences enregistrées côté serveur | [ ] | … | … |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [ ] | … | … |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

…

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [ ] | … | … |
| Saisie du formulaire conservée après l'échec | [ ] | … | … |
| Bouton pour réessayer | [ ] | … | … |
| Détection de l'état en ligne ou hors ligne | [ ] | … | … |
| Aucun doublon créé lorsque l'utilisateur réessaie | [ ] | … | … |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

…

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

…

---

## Étape 5 : Contrôle qualité final

- [ ] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [ ] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences)
- [ ] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [ ] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [ ] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [ ] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :** …

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [ ] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [ ] Vérifier une adresse e-mail à l'inscription
- [ ] Changer le statut d'une commande et consulter son historique
- [ ] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [ ] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [ ] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [ ] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [ ] Simuler une perte de connexion pendant un envoi de formulaire

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| … | … | … | … | … |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan final du projet

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** …

**Points à reprendre avec l'enseignant :** …
