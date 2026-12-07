# Règles de travail en binôme

## 1. Objectif

Ce document définit les règles de collaboration à respecter tout au long du projet afin de garantir une bonne organisation du travail, un historique Git propre et une intégration correcte du code.

Chaque membre du binôme s'engage à respecter ces règles.

## 2. Organisation des branches Git

Les branches suivantes sont utilisées :

| Branche | Rôle |
|---|---|
| `main` | Version stable et fonctionnelle du projet |
| `dev` | Branche principale de développement et d'intégration |
| `nom-fonctionnalite` | Développement d'une fonctionnalité |
| `fix/nom-probleme` | Correction d'un bug |

### Règles à respecter

- Il est interdit de travailler directement sur `main`.
- Il est interdit de travailler directement sur `dev` pour développer une nouvelle fonctionnalité.
- Chaque nouvelle fonctionnalité doit avoir sa propre branche.
- Chaque correction doit être réalisée dans une branche dédiée.
- Une branche doit être supprimée après son intégration si elle n'est plus nécessaire.

## 3. Messages de commit

Tous les messages de commit doivent etre courtes mais explicites.

### Types autorisés

| Type | Utilisation |
|---|---|
| `feat` | Ajout d'une fonctionnalité |
| `fix` | Correction d'un bug |
| `style` | Modification de l'apparence ou du formatage |
| `refactor` | Réorganisation du code sans changer son comportement |
| `docs` | Ajout ou modification de documentation |
| `test` | Ajout ou modification de tests |
### Exemples acceptés

```text
feat: ajouter la connexion utilisateur
fix: corriger la validation du formulaire
style: améliorer le design de la page accueil
refactor: simplifier la gestion des utilisateurs
docs: mettre à jour le README
test: ajouter les tests de connexion
```

### Règles à respecter

- Écrire les messages en français.
- Utiliser une description courte, claire et précise.
- Commencer par un type valide.
- Utiliser l'infinitif après le type.
- Ne pas utiliser de messages vagues comme `update`, `test`, `modification` ou `correction`.
- Ne pas regrouper des modifications sans rapport dans un même commit.
- Effectuer des commits régulièrement.

## 4. Procédure de développement

Chaque membre doit suivre les étapes suivantes :

1. Récupérer les dernières modifications de `dev`.
2. Créer une branche adaptée à son travail.
3. Développer uniquement la fonctionnalité qui lui est attribuée.
4. Tester son code avant de le partager.
5. Effectuer des commits réguliers.
6. Envoyer sa branche sur GitHub.

### Exemple de synchronisation

```bash
git checkout dev
git pull origin dev
git checkout feature/ma-fonctionnalite
```

### Exemple d'envoi des modifications

```bash
git add .
git commit -m "feat: ajouter ma fonctionnalite"
git push -u origin feature/ma-fonctionnalite
```

## 6. Gestion des conflits

En cas de conflit Git :

- Ne pas supprimer arbitrairement les modifications de l'autre membre.
- Identifier les fichiers concernés.
- Comparer les modifications des deux membres.
- Se concerter lorsque les changements touchent une même fonctionnalité.
- Résoudre les conflits en conservant les modifications nécessaires.
- Tester le projet après résolution.

En cas de doute, aucune modification conflictuelle ne doit être validée sans discussion préalable.

## 7. Répartition du travail

- Chaque membre doit connaître les fonctionnalités qui lui sont attribuées.
- Éviter de modifier simultanément les mêmes fichiers sans coordination.
- Prévenir l'autre membre avant toute modification importante d'un fichier partagé.
- Respecter les responsabilités définies au début de chaque tâche.
- Signaler rapidement les difficultés rencontrées.

## 8. Bonnes pratiques générales

- Toujours récupérer les dernières modifications avant de commencer une tâche.
- Ne jamais envoyer de fichiers temporaires ou inutiles.
- Ne jamais envoyer de mots de passe, clés API ou informations sensibles sur GitHub.
- Respecter l'organisation des dossiers du projet.
- Ne pas modifier le travail de l'autre membre sans concertation.
- Maintenir le fichier `.gitignore` à jour.
- Communiquer régulièrement sur l'avancement du travail.

---

**Document de référence :** Règles de collaboration Git    