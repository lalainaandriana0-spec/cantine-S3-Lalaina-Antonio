# Journal de travail : ETU004897

- **Nom et prénom** : RABENANDRASANA Lalaina Andrianina 
- **Numéro d'étudiant** : 4796
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/lalainaandriana0-spec/cantine-S3-Lalaina-Antonio
- **Binôme** : https://github.com/tonionoasy-ai

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Niveau 1 : route de réservation et règles R1 à R4 ; réponses aux questions dans `NOTES.md` | à compléter après le commit | Aucun pour l'instant : les cas doivent être rejoués dans le navigateur | Relecture par le binôme à faire |

## Difficultés rencontrées

Je dois faire attention aux dates impossibles, parce que PHP peut normaliser certaines dates invalides. J'ai donc comparé la date reformatée avec la valeur saisie. Pour la disponibilité, j'ai vérifié chaque journée et filtré les réservations confirmées.

## Apprentissages

J'ai compris que le serveur doit refaire les contrôles même si le formulaire semble limiter les saisies. J'ai aussi compris pourquoi il faut parcourir toute la période : un seul jour complet suffit pour refuser la réservation.
