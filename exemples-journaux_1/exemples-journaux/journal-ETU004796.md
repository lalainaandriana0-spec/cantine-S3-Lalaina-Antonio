# Journal de travail : ETU004796

- **Nom et prénom** : RABENANDRASANA Lalaina Andrianina
- **Numéro d'étudiant** : ETU004796
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/lalainaandriana0-spec/cantine-S3-Lalaina-Antonio.git
- **Binôme** : RANOASY Safidimahafaka Antonio (ETU004897)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Dépôt public créé, premier commit « Projet de départ » | 9223383 | Page d'accueil affichée avec les 10 réservations | Antonio a cloné le dépôt (étape 1 du guide) |
| 2026-12-18 | T2 : squelette `Validation` (R1 et R2, rien refusé pour l'instant) | 55927ee | La page s'affiche toujours sans erreur | Pas de relecture à ce stade |
| 2026-12-18 | T6 : squelette `Annulation` (rien fait pour l'instant) | 78de7be | La page s'affiche toujours sans erreur | Pas de relecture à ce stade |


## Difficultés rencontrées

- **Où placer les fichiers.** Le dépôt contient un dossier `cantine-tp-s3/` à l'intérieur du dossier du dépôt. Les chemins du guide (`src/...`) sont donc valables seulement depuis `cantine-tp-s3/`. Je l'ai vu avec `ls src` et `git status`. Solution : lancer toutes les commandes Git depuis `cantine-tp-s3/`.
- **Fichier absent.** Le guide cite `TACHES.md` (contrat d'interface) mais il n'existe pas dans le kit. Solution : avec Antonio, nous avons choisi nous-mêmes les noms des classes et ce que renvoie chaque règle (`null` si accepté, sinon le message de refus).
- **Montant au niveau 1.** Le guide annonce un montant de 0 pour T1, mais comme `Tarif` d'Antonio était déjà en place, N1-09 affiche 150 000 Ar et N1-17 affiche 66 000 Ar. Je l'ai vu en testant sur la page.

## Apprentissages

J'ai compris pourquoi on met chaque règle dans sa propre classe et pourquoi la date du jour est un paramètre du formulaire : les jeux d'essai donnent le même résultat tous les jours. Une erreur à ne plus faire : oublier de remplir mon nom et mes informations dans `NOTES.md` et les journaux dès le début.