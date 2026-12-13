# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Ric77-png |
| ETU 1 (numéro étudiant du membre 1) | 4308 |
| Membre 2 (nom, prénom) | Anjasoa06 |
| ETU 2 (numéro étudiant du membre 2) | 4369 |
| Contexte choisi (gargote, papeterie, autre) |papeterie|
| Nom du projet | Taratasy |
| Adresse du dépôt Git | https://github.com/Ric77-png/Papier|

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 06/12/26 |
| 2 | Environnement installé | Terminé | 06/12/26 |
| 3 | Premier « Hello » avec Flight | Terminé | 06/12/26 |
| 4 | Cahier des charges lu et note de recherche commencée | Terminé | 06/12/26 |
| 5 | Modèle de données et base SQLite | Terminé | 07/12/26|
| 6 | Première entité de bout en bout (clients) | Terminé | 10/12/26 |
| 7 | Authentification et rôles | Terminé | 11/12/26 |
| 8 | Maquettes et retours visuels | Terminé | 11/12/26 |
| 9 | Jalon de fin de séance | Terminé |11/12/26 |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :**   
Ricardo : depot et configuration de .gitignore
Anjasoa : regles de travail

**Difficultés rencontrées :** aucune

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8)
- [x] Composer installé (version : 2.9)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** aucune

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : ~~minimal~~ / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**  
Le navigateur envoie une requête à une URL (ex. http://localhost:8000/hello).  
Flight reçoit la requête et recherche dans les routes celle qui correspond au chemin demandé.  
Si une route correspond, Flight exécute la fonction associée et renvoie une réponse au client.  

…

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Consulter le catalogue | Oui | Oui | Oui | Oui |
| Rechercher un produit | Oui | Oui | Oui | Oui |
| Consulter les détails d'un produit | Oui | Oui | Oui | Oui |
| Créer un compte | Oui | Non | Non | Non |
| Se connecter | Oui | Oui | Oui | Oui |
| Modifier son profil | Non | Oui | Oui | Oui |
| Ajouter un produit au panier | Non | Oui | Non | Non |
| Passer une commande | Non | Oui | Non | Non |
| Consulter ses commandes | Non | Oui | Non | Non |
| Annuler une commande | Non | Oui (si autorisé) | Oui | Oui |
| Gérer les commandes | Non | Non | Oui | Oui |
| Ajouter un produit | Non | Non | Oui | Oui |
| Modifier un produit | Non | Non | Oui | Oui |
| Supprimer un produit | Non | Non | Oui | Oui |
| Gérer les catégories | Non | Non | Oui | Oui |
| Gérer les stocks | Non | Non | Oui | Oui |
| Consulter les statistiques | Non | Non | Oui | Oui |
| Gérer les utilisateurs | Non | Non | Non | Oui |
| Gérer les gestionnaires | Non | Non | Non | Oui |
| Gérer les rôles et permissions | Non | Non | Non | Oui |
| Configurer l'application | Non | Non | Non | Oui |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|Structurer une app FlightPHP|squelette recupéré dans terminal(flightphp/skeleton), point d'entrée dans: public/index.php, routes dans: app/config/routes.php, il y a les controllers et views dans app/controller et app/vue, l'injection des dépendances se fait via le constructeur des controleurs|Docs FlightPHP/ packagist|
| Sécuriser l'authentification|Ne jamais stocker de mot de passe en clair donc il faut dans inscription: password_hash($mdp, PASSWORD_DEFAULT) ,  dans connexion : password_verify($mdp, $hash) et stocker ensuite user_id et role dans $_SESSION| Bonnes pratiques PHP |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
<<<<<<< HEAD
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

### 1. Utilisateur

Représente les personnes qui utilisent l'application : clients, gestionnaires et administrateurs.

| Attribut | Type SQLite | Contraintes |
|---|---|---|
| id | INTEGER | PRIMARY KEY AUTOINCREMENT |
| nom | TEXT | NOT NULL |
| prenom | TEXT | NOT NULL |
| email | TEXT | NOT NULL UNIQUE |
| mot_de_passe | TEXT | NOT NULL |
| telephone | TEXT | NULL |
| role | TEXT | NOT NULL, CHECK (role IN ('utilisateur', 'gestionnaire', 'administrateur')) |
| date_creation | TEXT | NOT NULL |
| actif | INTEGER | NOT NULL DEFAULT 1, CHECK (actif IN (0, 1)) |

**Choix importants :**
- L'adresse email doit être unique.
- Le mot de passe est enregistré sous forme de hash.
- Le rôle détermine les permissions de l'utilisateur.
- Suppression logique grâce à l'attribut `actif`.

### 2. Categorie

Représente les différentes catégories de produits de la papeterie.

| Attribut | Type SQLite | Contraintes |
|---|---|---|
| id | INTEGER | PRIMARY KEY AUTOINCREMENT |
| nom | TEXT | NOT NULL UNIQUE |
| description | TEXT | NULL |
| actif | INTEGER | NOT NULL DEFAULT 1, CHECK (actif IN (0, 1)) |

**Choix importants :**
- Le nom d'une catégorie doit être unique.
- Une catégorie contenant des produits ne doit pas être supprimée physiquement.
- Suppression logique grâce à l'attribut `actif`.

### 3. Produit

Représente les articles disponibles dans la papeterie.

| Attribut | Type SQLite | Contraintes |
|---|---|---|
| id | INTEGER | PRIMARY KEY AUTOINCREMENT |
| categorie_id | INTEGER | NOT NULL, FOREIGN KEY REFERENCES Categorie(id) |
| nom | TEXT | NOT NULL |
| description | TEXT | NULL |
| reference | TEXT | UNIQUE |
| prix | INTEGER | NOT NULL, CHECK (prix >= 0) |
| quantite_stock | INTEGER | NOT NULL DEFAULT 0, CHECK (quantite_stock >= 0) |
| seuil_alerte | INTEGER | NOT NULL DEFAULT 5, CHECK (seuil_alerte >= 0) |
| image | TEXT | NULL |
| actif | INTEGER | NOT NULL DEFAULT 1, CHECK (actif IN (0, 1)) |

**Choix importants :**
- Chaque produit appartient à une catégorie.
- Le prix est stocké en Ariary sous forme d'entier.
- La quantité en stock ne peut pas être négative.
- Une alerte est déclenchée lorsque le stock atteint ou passe sous le seuil défini.
- Suppression logique grâce à l'attribut `actif`.

### 4. Commande

Représente une commande effectuée par un utilisateur.

| Attribut | Type SQLite | Contraintes |
|---|---|---|
| id | INTEGER | PRIMARY KEY AUTOINCREMENT |
| utilisateur_id | INTEGER | NOT NULL, FOREIGN KEY REFERENCES Utilisateur(id) |
| date_commande | TEXT | NOT NULL |
| montant_total | INTEGER | NOT NULL, CHECK (montant_total >= 0) |
| statut | TEXT | NOT NULL, CHECK (statut IN ('en_attente', 'validee', 'en_preparation', 'terminee', 'annulee')) |

**Choix importants :**
- Une commande appartient à un seul utilisateur.
- Une commande contient une ou plusieurs lignes de commande.
- Les statuts permettent de suivre l'évolution de la commande.
- Une commande ne doit pas être supprimée physiquement afin de conserver l'historique.
- Le stock est diminué lors de la validation de la commande.
- En cas d'annulation après validation, les quantités sont remises en stock.

### 5. LigneCommande

Représente les produits et leurs quantités dans une commande.

| Attribut | Type SQLite | Contraintes |
|---|---|---|
| id | INTEGER | PRIMARY KEY AUTOINCREMENT |
| commande_id | INTEGER | NOT NULL, FOREIGN KEY REFERENCES Commande(id) |
| produit_id | INTEGER | NOT NULL, FOREIGN KEY REFERENCES Produit(id) |
| quantite | INTEGER | NOT NULL, CHECK (quantite > 0) |
| prix_unitaire | INTEGER | NOT NULL, CHECK (prix_unitaire >= 0) |
| sous_total | INTEGER | NOT NULL, CHECK (sous_total >= 0) |

**Choix importants :**
- Chaque ligne appartient à une seule commande.
- Chaque ligne concerne un seul produit.
- Le prix unitaire est conservé au moment de l'achat pour préserver l'historique.
- Les lignes de commande sont conservées avec leur commande.
- Les produits référencés ne doivent pas être supprimés physiquement.

### 6. MouvementStock

Permet de conserver l'historique des entrées et sorties de stock.

| Attribut | Type SQLite | Contraintes |
|---|---|---|
| id | INTEGER | PRIMARY KEY AUTOINCREMENT |
| produit_id | INTEGER | NOT NULL, FOREIGN KEY REFERENCES Produit(id) |
| utilisateur_id | INTEGER | NOT NULL, FOREIGN KEY REFERENCES Utilisateur(id) |
| type_mouvement | TEXT | NOT NULL, CHECK (type_mouvement IN ('entree', 'sortie')) |
| quantite | INTEGER | NOT NULL, CHECK (quantite > 0) |
| motif | TEXT | NULL |
| date_mouvement | TEXT | NOT NULL |

**Choix importants :**
- Chaque mouvement concerne un produit.
- Chaque mouvement est effectué par un utilisateur autorisé.
- Une entrée augmente la quantité disponible.
- Une sortie diminue la quantité disponible.
- Chaque mouvement est conservé pour assurer la traçabilité du stock.
- Suppression physique interdite.

### Gestion du panier

Le panier est conservé dans la session PHP.

**Choix importants :**
- Aucun compte utilisateur n'est nécessaire pour stocker temporairement le panier en session.
- Les produits et leurs quantités sont conservés pendant la navigation.
- Lors de la validation, les données du panier sont enregistrées dans `Commande` et `LigneCommande`.
- Le stock est vérifié à nouveau avant la validation définitive.

### Relations entre les entités

- Un utilisateur peut effectuer plusieurs commandes.
- Une catégorie peut contenir plusieurs produits.
- Un produit appartient à une seule catégorie.
- Une commande contient plusieurs lignes de commande.
- Une ligne de commande concerne un seul produit.
- Un produit peut avoir plusieurs mouvements de stock.
- Un utilisateur peut effectuer plusieurs mouvements de stock.

### Gestion des stocks et des commandes

- Lorsqu'une commande est validée, les quantités correspondantes sont retirées du stock.
- Lorsqu'une commande validée est annulée, les quantités sont restituées.
- Chaque entrée et sortie de stock est enregistrée dans `MouvementStock`.
- Les opérations de modification du stock et d'enregistrement des mouvements sont effectuées dans une transaction SQLite.
- Une commande terminée ne peut plus être annulée automatiquement.

### Contraintes générales

- Toutes les clés primaires sont des identifiants auto-incrémentés.
- Les clés étrangères garantissent l'intégrité des relations.
- Les clés étrangères SQLite sont activées avec `PRAGMA foreign_keys = ON`.
- Les dates sont stockées au format ISO 8601 (`YYYY-MM-DD HH:MM:SS`).
- Les suppressions logiques sont privilégiées pour les utilisateurs, catégories et produits.
- Les commandes, lignes de commande et mouvements de stock sont conservés pour préserver l'historique.
- Les montants sont stockés en Ariary sous forme d'entiers pour éviter les erreurs de calcul liées aux nombres décimaux.

…


---

## Étape 6 : Première entité de bout en bout (clients)
| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 10/12/26 | 4308 |
| Pagination | [x] | 10/12/26 | 4308 |
| Détail | [x] |10/12/26 | 4308 |
| Page 404 pour un identifiant inexistant | [x] | 10/12/26 | 4308 |
| Formulaire de création avec validation côté serveur | [x] | 10/12/26 | 4308 |
| Modification | [x] | 10/12/26 | 4308 |
| Suppression avec confirmation | [x] | 10/12/26 | 4308 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**
-Pour la liste, Dans ClientController, apres le routage dirigé vers le controller , on met 10 par page et la pagination se fait avec LIMIT et OFFSET, on compte le total pour savoir combien de pages a afficher et recuperer que les 10 clients de la page courante.

-Pour le détail, toujours dans client controller, on execute le requete qui pointe son id, role et actif et pour le 404 , utilisation de la methode notFound() pour afficher la page 404

-Pour la création avec validation, le route /clients/create c'est pour afficher le formulaire et /clients pour traiter l'envoi et dans la fonction store, on a la validation coté serveur en rendant le nom obligatoire, etc... , reafficher les erreurs en cas d'erreurs.

Pour la modification, update a le meme role que store mais avec un UPDATE et une vérification que le client existait

Suppression : Logique (champ actif) pour préserver l'intégrité référentielle avec les commandes.
…
---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 11-12-26 | ETU 2 |
| Connexion avec mot de passe haché | [X] | 11-12-26  | ETU 2 |
| Déconnexion | [x] | 11-12-26 | ETU 2 |
| Protection des pages selon le rôle | [x] | 11-12-26 | ETU 2 |
| Contrôle des droits sur chaque route | [x] | 11-12-26 | ETU 2 |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**
Supprimer ou modifier un client en tant de `gestionnaire` -> forbidden
Acces direct a la page des clients via l'url `localhost:8000/clients` -> redirection direct vers la page de login 

---

## Étape 8 : Maquettes et retours visuels

- [x] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …
- Interface sobre
- Zones de formulaire avec fond bleu clair pour les champs obligatoires.
- Messages d'erreur affichés en rouge sous les champs concernés.
- Couleurs : fond blanc, en-têtes gris clair, boutons d'action sobres.


## Étape 9 : Jalon de fin de séance

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| 4308 | étapes: 1,2,4,5,6,8,9|
| 4369 | étapes: 2,3,4,5,7 |

--- 

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :**
Etape 8 : 
Messages de succès et d'erreur présents et État « liste vide » présent.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** 
Routage, fonctions flight par défaut , structure MVC de flight php, LIMIT et OFFSET

**Points à reprendre avec l'enseignant :** 
-Ecrire les sql
-Améliorer les compétences en routage , sur l'écriture des fonctions, les syntaxes, etc...
-Droits sur les routes
