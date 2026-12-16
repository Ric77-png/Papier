# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ                                       | Valeur                              |
| ------------------------------------------- | ----------------------------------- |
| Membre 1 (user git)                         | Ric77-png                           |
| ETU 1 (numéro étudiant du membre 1)         | 4308                                |
| Membre 2 (user git)                         | Anjasoa06                           |
| ETU 2 (numéro étudiant du membre 2)         | 4369                                |
| Contexte choisi (gargote, papeterie, autre) | papeterie                           |
| Nom du projet                               | Taratasy                            |
| Adresse du dépôt Git                        | https://github.com/Ric77-png/Papier |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [x] Les rôles et la protection des routes fonctionnent
- [x] Les clients : liste, détail, création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [x] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** …
Routages, fonctions, sql, pagination

## Vue d'ensemble

| #   | Étape                                         | Statut  | Date de fin |
| --- | --------------------------------------------- | ------- | ----------- |
| 1   | Produits et catégories                        | Terminé | …           |
| 2   | Commandes et lignes de commande               | Terminé | …           |
| 3   | Tri, recherche et filtres                     | À faire | …           |
| 4   | Formulaires complets                          | À faire | …           |
| 5   | Suppression logique et suppression définitive | À faire | …           |
| 6   | Tableau de bord                               | À faire | …           |
| 7   | Profil et paramètres                          | À faire | …           |
| 8   | Navigation et retours à l'utilisateur         | À faire | …           |
| 9   | Design finalisé                               | À faire | …           |
| 10  | Jalon final et démonstration                  | À faire | …           |

---

## Étape 1 : Produits et catégories

| Fonction                                                           | Fait | Date     | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------------------ | ---- | -------- | -------------------------------------- |
| Tables `Category` et `Product` ajoutées au schéma                  | [x]  | 14/12/26 | ETU 1                                  |
| Liste des produits avec leur catégorie                             | [x]  | 14/12/26 | ETU 1                                  |
| Détail d'un produit                                                | [x]  | 14/12/26 | ETU 1                                  |
| Création et modification d'un produit (prix, stock, catégorie)     | [x]  | 14/12/26 | ETU 1                                  |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x]  | 14/12/26 | ETU 1                                  |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**
id categorie clé étrangère parce que chaque produits a une catégorie.

…

---

## Étape 2 : Commandes et lignes de commande

| Fonction                                                                  | Fait | Date     | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------------------------- | ---- | -------- | -------------------------------------- |
| Tables `Order` et `OrderLine` ajoutées au schéma                          | [x]  | 14-12-26 | ETU 2                                  |
| Création d'une commande avec plusieurs lignes                             | [x]  | 14-12-26 | ETU 2                                  |
| Prix unitaire copié dans la ligne (`unit_price`)                          | [x]  | 14-12-26 | ETU 2                                  |
| Total de la commande recalculé à chaque modification des lignes           | [x]  | 14-12-26 | ETU 2                                  |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [x]  | 14-12-26 | ETU 2                                  |
| Liste et détail d'une commande avec le client et les lignes               | [x]  | 14-12-26 | ETU 2                                  |
| Un utilisateur ne modifie que ses propres commandes                       | [x]  | 15-12-26 | ETU 2                                  |
| Annulation d'une commande par le gestionnaire                             | [x]  | 15-12-26 | ETU 2                                  |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

Le total d'une commande est calculé en additionnant les sous-totaux de toutes ses lignes (quantité × prix unitaire).  
Des triggers SQLite recalculent automatiquement ce total après chaque ajout, modification ou suppression d'une ligne.  
Le prix unitaire est copié dans la ligne pour conserver le prix appliqué au moment de la commande, même si le prix du produit change ensuite 

…

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

…

---

## Étape 3 : Tri, recherche et filtres

| Fonction                                                              | Fait | Date     | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------------------------------------- | ---- | -------- | -------------------------------------- |
| Tri par colonne sur l'ensemble des données (côté serveur)             | [x]  | 15-12-26 | 2                                      |
| Recherche textuelle avec délai de déclenchement                       | [x]  | 15-12-26 | 2                                      |
| Filtres (statut, date, catégorie)                                     | [x]  | 15-12-26 | 2                                      |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x]  | 15-12-26 | 2                                      |
| Message clair quand aucun résultat ne correspond                      | [x]  | 15-12-26 | 2                                      |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**
L’utilisateur choisit un filtre sur la page, et ses critères sont envoyés dans l’adresse (URL).  
Le contrôleur lit ces critères et les ajoute à la requête SQL.  
La base renvoie les résultats correspondants, qui sont affichés dans la liste.  
…

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** …

---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné
- [x] Saisie conservée après une erreur
- [x] Protection contre le double envoi (bouton désactivé ou jeton)
- [x] Validation côté serveur au moins aussi stricte que côté client
- [x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire                       | Règles de validation                                                                                                       | Message d'erreur affiché                                              |
| -------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------- |
| Produit(creation,modification)   | Nom obligatoire ; catégorie obligatoire ; prix numérique ≥ 0 ; stock numérique ≥ 0 ; seuil d'alerte numérique (défaut 5) ; | « Le nom est obligatoire. », « La catégorie est obligatoire. »etc...  |
| Categorie(creation,modification) | nom obligatoire et unique, description optionnelle                                                                         | « Le nom est obligatoire. », « Cette catégorie existe déjà. »         |
| Commande(creation)               | Client obligatoire et existant ; produit obligatoire et existant ; quantité entière > 0 ; stock suffisant                  | « Le client est obligatoire. », « Le produit est obligatoire. »etc... |
---

## Étape 5 : Suppression logique et suppression définitive

- [x] Champ `deleted_at` présent sur les entités concernées
- [x] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [x] Les listes et les recherches ignorent les lignes supprimées
- [x] Suppression définitive réservée à l'administrateur
- [ ] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

Règle choisie : suppression logique.

Clients : la suppression logique (deleted_at) masque le client mais conserve ses commandes. La suppression définitive est bloquée par FOREIGN KEY ... ON DELETE RESTRICT .

Catégories : la suppression logique est refusée si la catégorie contient des produits actifs .

Produits : la suppression logique est autorisée ; les lignes de commande conservent prix_unitaire et produit_id. historique reste visible

## Étape 6 : Tableau de bord

| Fonction                                 | Fait | Date     | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ---------------------------------------- | ---- | -------- | -------------------------------------- |
| Commandes du jour                        | [x]  | 15.12.26 | ETU 2                                  |
| Chiffre d'affaires                       | [x]  | 15.12.26 | ETU 2                                  |
| Commandes en attente                     | [x]  | 15.12.26 | ETU 2                                  |
| Choix de la période                      | [x]  | 15.12.26 | ETU 2                                  |
| Graphique d'évolution adapté à la donnée | [x]  | 15.12.26 | ETU 2                                  |
| Totaux identiques à ceux des listes      | [X]  | 15.12.26 | ETU 2                                  |

**Type de graphique choisi et justification :**
Graphique en courbes (linéaire) : choisi pour visualiser l'évolution du chiffre d'affaires au fil du temps et faciliter la comparaison entre les différentes périodes.    
   …

**Requête SQL principale du tableau de bord (à coller) :**

```sql
SELECT
    strftime('%Y-%m', date_commande, '+3 hours') AS periode,
    SUM(montant_total) AS chiffre_affaires,
    COUNT(*) AS nombre_commandes
FROM Commande
WHERE statut IN ('validee', 'en_preparation', 'terminee')
GROUP BY periode
ORDER BY periode ASC;
```

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail
- [x] Changement de mot de passe avec saisie de l'ancien
- [x] Aucun champ « rôle » accepté dans une requête de profil
- [x] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** …

---

## Étape 8 : Navigation et retours à l'utilisateur

- [ ] Fil d'Ariane sur les écrans de détail et de formulaire
- [ ] Retour arrière et rafraîchissement sans perte de contexte
- [ ] Message de succès et d'erreur après chaque action
- [ ] Indicateur de chargement ou retour visuel après une action
- [ ] État « liste vide » avec consigne
- [ ] Aucune trace technique affichée à l'utilisateur
- [ ] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** …

---

## Étape 9 : Design finalisé

- [x] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [x] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [x] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [ ] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Maquettes et charte ajoutées au dépôt
- [x] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [x] S'inscrire, puis se connecter
- [x] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [x] Créer une commande de deux lignes pour ce client
- [x] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [x] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [x] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [x] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [x] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : …**
https://github.com/Ric77-png/Papier
---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
| 5 | deepseek | différence entre la suppression definitive et de supprimer | ---------------------- | ca a marché mais il y avait des petites erreurs |
| 9  |    chatgpt   |template/css                   | …                      |template adapté pour tous les pages             |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**
dans les index de categories, produits et clients il a mis le role dans $SESSION et l'option suppression definitive n'a pas marché ; reperé car il n'y avait pas de supprimer definitivement dans /categories et /produits

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**
la suppression logique ou soft delete: en utilisant deleted_at = NOW() la ligne reste en base meme si supprimé 
la suppression definitive ou hard delete en admin la ligne disparait pour toujours

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
| ---- | ----- | ------- | ------------- | -------- |
| …    | …     | …       | …             | …        |

---

## Répartition globale du travail

| Membre           | Principales contributions |
| ---------------- | ------------------------- |
| Membre 1 (ETU 1) | 4308                        |
| Membre 2 (ETU 2) | 4369                         |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** filtrage, suppression definitive, 

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …


**Points à reprendre avec l'enseignant :** …
sql, routage avec les roles, routes groupé 