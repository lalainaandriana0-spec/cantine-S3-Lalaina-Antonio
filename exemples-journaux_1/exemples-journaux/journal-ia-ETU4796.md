# Journal IA : ETU004796

- **Nom et prénom** : RABENANDRASANA Lalaina Andrianina
- **Numéro d'étudiant** : ETU004796

## Usages de l'IA

J'ai utilisé l'IA (Claude) pour avancer dans ce TP. Elle m'a fourni du code, que je déclare ci-dessous ligne par ligne.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude | J'ai donné le guide du TP et demandé de continuer à l'étape 3 : écrire les squelettes `Validation` et `Annulation` | **Gardée** telle quelle : les deux classes ne refusent rien, comme le demande le guide | `php -l` sans erreur, page `http://localhost:8000` affichée | 55927ee, 78de7be |
| 2 | 2026-12-18 | Claude | J'ai demandé d'écrire la route `POST /reserver` (T1) | **Gardée** : ordre R1, R2, R3, R4, puis prix et enregistrement, requêtes préparées | N1-09 et N1-17 testés dans le navigateur, la réservation apparaît dans la liste | 4908bae  |
| 3 | 2026-12-18 | Claude | J'ai demandé d'écrire les règles R1 et R2 dans `Validation` | **Gardée** | N1-01 à N1-14 avec `verifier.py` (script fourni par Claude) et quelques cas à la main | 42bb3fd |
| 4 | 2026-12-18 | Claude | J'ai demandé le code de `Dates`, `Delai`, `Disponibilite` et `Tarif` (classes confiées à Antonio) et je les lui ai transmises | **Gardée**. Ces fichiers sont commités par Antonio : voir son journal | N1-15 à N1-24 testés sur le code d'Antonio |  |
| 5 | 2026-12-18 | Claude | J'ai demandé le plan des étapes, les commandes Git, les textes des journaux et des brouillons pour les réponses de `NOTES.md` | **Gardée** comme base : les réponses de `NOTES.md` sont celles que je peux expliquer | `git status` avant chaque commit, `git log --author` pour les hash |  |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : le guide annonce un montant de 0 à T1, et l'IA m'a prévenue que les montants attendus seraient 150 000 Ar (N1-09) et 66 000 Ar (N1-17) à cause de `Tarif`. Je l'ai vérifié sur la page. L'IA a aussi signalé que `TACHES.md`, cité par le guide, n'existe pas dans le kit : nous avons donc choisi nous-mêmes les signatures.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : À_REMPLIR