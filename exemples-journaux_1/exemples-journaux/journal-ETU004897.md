# Journal de travail : ETU004897

- **Nom et prénom** : RANOASY Safidimahafaka Antonio
- **Numéro d'étudiant** : ETU004897
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/lalainaandriana0-spec/cantine-S3-Lalaina-Antonio.git
- **Binôme** : RABENANDRASANA Lalaina Andrianina (ETU004796)

> **Note sur les hashes :** les hashes ci-dessous sont ceux des commits présents dans le dépôt fourni. À la vérification de son historique Git, ces trois commits affichent Lalaina comme auteur Git. Ils sont conservés comme références des modifications concernées, mais ne prouvent pas à eux seuls que le commit a été créé par Antonio. Si le travail a été réalisé par Antonio après ces commits, il faut créer un commit de transfert/correction avec son identité Git plutôt que modifier rétroactivement l'auteur.

## Journal des tâches

| Date | Tâche réalisée / prise en charge | Hash du commit de référence | Jeux d'essai | Relecture croisée |
|---|---|---|---|---|
| 2026-12-18 | T1 : prise en charge de la route `POST /reserver` : lecture du formulaire, exécution des règles R1 à R4 dans l'ordre, calcul du prix, enregistrement préparé et affichage du message | `4908bae` | N1-09 et N1-17 : réservations acceptées et visibles dans la liste (selon les vérifications indiquées) | Relecture par Lalaina : à confirmer et à documenter |
| 2026-12-18 | T2 : prise en charge de R1 et R2 dans `Validation` : nom, nombre de couverts, menu, dates et durée | `42bb3fd` | N1-01 à N1-14 (selon les vérifications indiquées) | Relecture par Lalaina : à confirmer et à documenter |
| 2026-12-18 | T4 : tests croisés du niveau 1 portant sur R3 et R4 (`Dates`, `Delai`, `Disponibilite`) et préparation des réponses 1 et 3 de `NOTES.md` | `8ad90fa` | N1-15 à N1-24 : résultats détaillés à conserver avec les preuves de test | Relecture du code et des résultats par Lalaina : à confirmer |

## Difficultés rencontrées

- **Ordre des contrôles.** La route doit exécuter R1, R2, R3 puis R4. Cela évite notamment d'utiliser une période invalide dans le contrôle de disponibilité et garantit qu'un seul premier refus est affiché.
- **Dates réellement valides.** Une date au bon format n'est pas forcément une date existante. Le contrôle doit notamment refuser `2026-02-30`.
- **Disponibilité par jour.** Le contrôle R4 doit examiner chaque journée de la période et ne compter que les réservations confirmées.

## Apprentissages

J'ai travaillé sur le lien entre la route HTTP, les classes de validation et l'enregistrement en base. J'ai également retenu l'intérêt des requêtes préparées et de l'ordre fixe des règles de validation.

