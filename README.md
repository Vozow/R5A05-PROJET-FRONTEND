# R5A05 - Frontend Bask'Ip

Frontend PHP de l'application Bask'Ip (gestion d'une équipe de basket), reprise du frontend R4.01
adaptée à l'API Spring Boot du projet R5A05 (`R5A05-PROJET`).

## Objectif

Pouvoir réaliser différentes opérations comme :
- **Équipe** : ajout, modification, suppression, recherche et filtre des joueurs ; commentaires (ajout, modification, suppression).
- **Matchs** : programmation, modification (score compris), suppression des matchs à venir ; filtre tous / à venir / passés.
- **Préparation** : composition de l'équipe (un titulaire et un remplaçant par poste) pour les matchs en préparation.
- **Revue** : notation des joueurs (0 à 20) pour les matchs terminés.
- **Statistiques** : statistiques d'un joueur.

Les règles métier sont vérifiées par l'API : les messages d'erreur qu'elle renvoie sont affichés tels quels.
La sécurité est également géré, un utilisateur non authentifié n'a pas accès aux données. Un utilisateur non-admin n'a pas le droit des les modifier.

## Pages

- **Équipe** : ajout, modification, suppression, recherche et filtre des joueurs ; commentaires (ajout, modification, suppression).
- **Matchs** : programmation, modification (score compris), suppression des matchs à venir ; filtre tous / à venir / passés.
- **Préparation** : composition de l'équipe (un titulaire et un remplaçant par poste) pour les matchs en préparation.
- **Revue** : notation des joueurs (0 à 20) pour les matchs terminés.
- **Statistiques** : statistiques d'un joueur.

Les règles métier sont vérifiées par l'API : les messages d'erreur qu'elle renvoie sont affichés tels quels.

## Connexion

La connexion utilise les comptes du backend. Le token JWT renvoyé par l'API est gardé en session et envoyé à chaque requête.

| Compte | Mot de passe | Droits |
| --- | --- | --- |
| `admin` | `admin` | Coach : accès complet |
| `user` | `user` | Joueurs : consultation seule, commentaires compris |

## Projet Backend :

R5A05-PROJET : https://github.com/Vozow/R5A05-PROJET
