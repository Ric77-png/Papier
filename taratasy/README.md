from pathlib import Path

content = """# Taratasy

Application web de gestion d'une papeterie : consultation des produits, gestion des clients et des commandes, suivi des ventes et administration selon le rôle de l'utilisateur.

## 1. Prérequis

Avant l'installation, vérifier que les éléments suivants sont disponibles :

- PHP 8.1 ou supérieur
- Composer
- SQLite 3
- L'extension PHP `pdo_sqlite`
- Un navigateur web récent

Vérifier les installations :

```bash
php -v
composer --version
sqlite3 --version
php -m | grep -i sqlite
```

Si `pdo_sqlite` n'apparaît pas, installer/activer l'extension SQLite correspondant à votre version de PHP.

## 2. Installation

Cloner le dépôt puis entrer dans le dossier du projet :

```bash
git clone <URL_DU_DEPOT>
cd taratasy
```

Installer les dépendances PHP :

```bash
composer install
```

Vérifier que le fichier de configuration `app/config/config.php` utilise bien la base SQLite du projet. Dans la configuration actuelle, le chemin actif est :

```text
database.sqlite
```

Il s'agit du fichier `database.sqlite` situé à la racine du projet.

Créer le fichier de base de données s'il n'existe pas :

```bash
touch database.sqlite
```

Appliquer les migrations :

```bash
php runway migrate
```

> Les migrations créent et mettent à jour les tables de l'application. Ne lancez pas manuellement les mêmes migrations avec SQLite en plus de Runway.

## 3. Lancement de l'application

Depuis la racine du projet, démarrer le serveur PHP intégré :

```bash
php -S localhost:8000 -t public
```

Ouvrir ensuite l'application dans le navigateur :

[http://localhost:8000](http://localhost:8000)

Pour arrêter le serveur, revenir dans le terminal et faire `Ctrl + C`.

## 4. Comptes de démonstration

Les comptes ci-dessous sont définis dans les données initiales du projet. Le mot de passe commun est :

```text
password123
```

| Rôle | Adresse e-mail | Mot de passe |
|---|---|---|
| Administrateur | `admin@taratasy.mg` | `password123` |
| Gestionnaire | `gestion1@taratasy.mg` | `password123` |
| Gestionnaire | `gestion2@taratasy.mg` | `password123` |
| Utilisateur / Client | `miora@example.mg` | `password123` |
| Utilisateur / Client | `feno@example.mg` | `password123` |
| Utilisateur / Client | `tiana@example.mg` | `password123` |

Un autre compte client existe dans les données initiales, mais il est désactivé :

- E-mail : `lova@example.mg`
- Mot de passe : `password123`
- Statut : inactif

### Comptes clients de démonstration supplémentaires

Un jeu de données complémentaire peut créer 20 comptes clients :

- `client01@demo.taratasy.mg` à `client20@demo.taratasy.mg`
- Mot de passe : `password123`
- Rôle : utilisateur / client

Ce jeu de données est facultatif. S'il est fourni dans le fichier `seed_demo.sql`, exécutez-le directement avec SQLite depuis la racine du projet :

```bash
sqlite3 -bail database.sqlite < seed_demo.sql
```

Si le fichier se trouve encore dans le dossier `migrations`, déplacez-le d'abord à la racine du projet :

```bash
mv migrations/seed_demo.sql seed_demo.sql
```

**Important :** `seed_demo.sql` est un script de données de démonstration, pas une migration Runway. Ne l'exécutez pas avec `php runway migrate`.

## 5. Utilisation de l'application

### Connexion

1. Ouvrir l'application dans le navigateur.
2. Saisir l'adresse e-mail d'un des comptes de démonstration.
3. Saisir son mot de passe (`password123` pour les comptes fournis).
4. Valider le formulaire de connexion.

Les pages et les actions accessibles dépendent du rôle associé au compte.

### Administrateur

Le compte administrateur permet d'accéder aux fonctionnalités d'administration, notamment :

- consulter le tableau de bord ;
- gérer les utilisateurs et les accès ;
- consulter les indicateurs et le chiffre d'affaires ;
- accéder aux fonctionnalités de gestion prévues pour l'administration.

### Gestionnaire

Un gestionnaire peut notamment :

- consulter et gérer les clients ;
- gérer le catalogue de produits et les catégories ;
- consulter les commandes ;
- traiter les commandes selon leur statut ;
- suivre l'activité de la papeterie.

### Utilisateur / Client

Un client peut notamment :

- consulter le catalogue ;
- rechercher et filtrer les produits ;
- consulter la fiche d'un produit ;
- gérer son profil ;
- passer des commandes ;
- consulter ses commandes et leur statut ;
- modifier ou annuler une commande lorsqu'elle est encore en attente.

## 6. Base de données

La base utilisée par la configuration actuelle est :

```text
database.sqlite
```

Elle se trouve à la racine du projet. Les migrations sont gérées avec Runway :

```bash
php runway migrate
```

Les montants des commandes sont recalculés à partir des lignes de commande. Le stock est mis à jour lors de la validation d'une commande par un gestionnaire.

## 7. Dépannage

### La commande `php runway migrate` ne fonctionne pas

- Vérifier que les dépendances sont installées avec `composer install`.
- Vérifier que le terminal se trouve à la racine du projet.
- Vérifier que PHP dispose de l'extension `pdo_sqlite`.

### La base de données ne s'ouvre pas

Vérifier que le fichier `database.sqlite` existe à la racine du projet et que le processus PHP a le droit d'y accéder.

### Le navigateur affiche une erreur 404

Vérifier que le serveur a été lancé avec le dossier `public` comme racine :

```bash
php -S localhost:8000 -t public
```

### La connexion est refusée

- Vérifier l'adresse e-mail et le mot de passe.
- Utiliser un compte actif.
- Vérifier que les données initiales ont bien été chargées dans la base de données.

## 8. Sécurité

Les identifiants présentés dans ce README sont réservés à la démonstration et au développement local. Ne pas conserver ces mots de passe sur une installation accessible publiquement. Pour un déploiement réel, créer des comptes personnels et utiliser des mots de passe robustes.

---

Projet **Taratasy** — application de gestion de papeterie.
"""

path = Path("/mnt/data/README.md")
path.write_text(content, encoding="utf-8")
print(f"README créé : {path}")


**TEST DE MOT DE PASSE oublié:** 
- Verifier le lien envoyé dans app/log/emails.log.
- Copier coller le /reinitialiser/{token} pour réinitialiser le mot de passe.