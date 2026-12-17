# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Ric77-png |
| ETU 1 (numéro étudiant du membre 1) | 4308 |
| Membre 2 (user git) | Anjasoa06 |
| ETU 2 (numéro étudiant du membre 2) | 4369 |
| Contexte choisi (gargote, papeterie, autre) | papeterie |
| Nom du projet | Taratasy |
| Adresse du dépôt Git | https://github.com/Ric77-png/Papier |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [x] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [x] Tri, recherche et filtres fonctionnent côté serveur
- [x] La suppression logique (`deleted_at`) fonctionne
- [x] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [x] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Terminé | 16/12/26 |
| 2 | Vérification de l'adresse e-mail | À faire | … |
| 3 | Journal des actions sensibles | À faire | … |
| 4 | Historique des changements de statut des commandes | À faire | … |
| 5 | Tests de sécurité de la partie 1 | À faire | … |
| 6 | Jalon de la partie 1 | À faire | … |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [x] | 16/12/26 | ETU 1 |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 16/12/26 | ETU 1 |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x] | 16/12/26 | ETU 1 |
| Page de saisie du nouveau mot de passe | [x] | 16/12/26 | ETU 1 |
| Jeton à usage unique, invalidé après emploi | [x] | 16/12/26 | ETU 1 |
| Message identique que le compte existe ou non | [x] | 16/12/26 | ETU 1 |
| Limite du nombre de demandes par adresse ou par période | [x] | 16/12/26 | ETU 1 |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 30 minutes parce que c'est assez long pour que l'utilisateur clique sur le lien

- Jeton stocké en clair ou haché, avec la raison : 
Jeton haché car si la base est compromise, le jeton brut est pas lisible

- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : 
Envoi stimulé dans app/log/email.log

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

Pour la sécurité , car un jeton a usage unique empeche qu'un lien deja utilisé soit rejoué pour reprendre controle d'un compte

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [x] | 16-12-26 | ETU 2 |
| Lien de vérification envoyé à l'inscription | [x] | 16-12-26 | ETU 2 |
| Renvoi possible du lien | [x] | 16-12-26 | ETU 2 |
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 16-12-26 | ETU 2 |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 16-12-26 | ETU 2 |
| Ancienne adresse conservée jusqu'à la confirmation | [X] | 16-12-26 | ETU 2 |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

Un utilisateur n'a pas acces a la liste des ses commandes si son email n'est pas verifie

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [x] | 17-12-26 | ETU 2 |
| Connexions échouées enregistrées | [x] | 17-12-26 | ETU 2 |
| Suppressions (logiques et définitives) enregistrées | [x] | 17-12-26 | ETU 2 |
| Changements de rôle enregistrés | [x] | 17-12-26 | ETU 2 |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 17-12-26 | ETU 2 |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 17-12-26 | ETU 2 |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 17-12-26 | ETU 2 |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| Supprimer un produit |  |
| Supprimer un Un client |  |

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [x] | 17-12-26 | ETU 2 |
| Enregistrement automatique à chaque changement de statut | [x] | 17-12-26 | ETU 2 |
| Affichage chronologique dans le détail d'une commande | [x] | 17-12-26 | ETU 2 |
| Transitions de statut autorisées définies et contrôlées côté serveur | [ ] | … | … |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| en attente | annnuler, en preparation | admin, gestionnaire |
| en preparation | annnuler, valider | admin, gestionnaire |

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | lien expiré|
| Jeton de réinitialisation déjà utilisé | Refusé | Message que le jeton a été déja utilisé et meme si on réinitialise , ca ne marche pas |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | Si un compte existe avec cette adresse, un lien de réinitialisation a été envoyé. |
| Plusieurs demandes rapprochées | Limite appliquée | … |
| Accès au journal avec un compte non administrateur | Refus (403) | message forbidden |
| Changement de statut non autorisé par un utilisateur | Refus | message forbidden|

**Autres tests réalisés :** …

---

## Étape 6 : Jalon de la partie 1

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : …**

https://github.com/Ric77-png/Papier

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|1|deepseek|forgotpassword|verification de la base et controller et views |Nouveau controller , routes, table, view|
| … | … | … | … | … |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | mot de passe oublié, test, front- end |
| Membre 2 (ETU 2) | verification de l'email, enregistrement des donnees sensibles auditlog |

---

## Bilan de la partie 1

**Points réussis :** …

**Difficultés principales :** mot de passe oublié, generation des tokens pours les emails

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** …
Notion "mot de passe oublier" créer un nouveau controller car un controller = une responsabilité donc un nouveau table aussi. dans le controller on le stock dans une session, on fait les requetes pour le lien et la reinitialisation , on génere les token  avec des nouveaux fonctions comme : 
  bin2hex(random_bytes(32));
hash('sha256', $token);
et on cree une vue pour le controller  
Pour verifier un email, il faut leurs attribuer a chacun un token, generer pas un service dedie et integrer dans le controller

**Points à reprendre avec l'enseignant :** …