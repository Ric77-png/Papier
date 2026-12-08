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
| 1 | Organisation du binôme | Terminé | … |
| 2 | Environnement installé | À faire | … |
| 3 | Premier « Hello » avec Flight | À faire | … |
| 4 | Cahier des charges lu et note de recherche commencée | À faire | … |
| 5 | Modèle de données et base SQLite | À faire | … |
| 6 | Première entité de bout en bout (clients) | À faire | … |
| 7 | Authentification et rôles | À faire | … |
| 8 | Maquettes et retours visuels | À faire | … |
| 9 | Jalon de fin de séance | À faire | … |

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

- [ ] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [ ] Fichier `schema.sql` écrit
- [ ] Fichier `seed.sql` avec des données de démonstration
- [ ] Base SQLite créée à partir des scripts
- [ ] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

…

**Difficultés rencontrées :** …

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [ ] | … | … |
| Pagination | [ ] | … | … |
| Détail | [ ] | … | … |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [ ] | … | … |
| Modification | [ ] | … | … |
| Suppression avec confirmation | [ ] | … | … |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [ ] | … | … |
| Connexion avec mot de passe haché | [ ] | … | … |
| Déconnexion | [ ] | … | … |
| Protection des pages selon le rôle | [ ] | … | … |
| Contrôle des droits sur chaque route | [ ] | … | … |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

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
| Membre 1 | … |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
