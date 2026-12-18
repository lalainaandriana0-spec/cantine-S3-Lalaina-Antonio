# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | RABENANDRASANA Lalaina Andrianina | ETU004796 | lalainaandriana0-spec |
| Étudiant B | RANOASY Safidimahafaka Antonio | ETU004897 | IDENTIFIANT_GITHUB_ANTONIO |

Adresse du dépôt public : https://github.com/lalainaandriana0-spec/cantine-S3-Lalaina-Antonio.git

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

- **Une règle = une classe** dans `src/` : `Validation` (R1 et R2), `Delai` (R3), `Disponibilite` (R4), `Tarif` (R5, R6, R7), `Annulation` (R8). Les routes sont dans `public/index.php`.
- **Contrat commun** : une règle renvoie `null` si la demande est acceptée, sinon le message de refus qui commence par le numéro de la règle (« R1 : ... »). La route s'arrête au premier refus et n'enregistre rien. `Annulation::annuler` renvoie un tableau `ok` / `message`.
- **Date du jour** : elle vient du champ du formulaire, jamais de l'horloge du serveur.
- **SQL** : uniquement des requêtes préparées. Les annulations ne suppriment rien : le statut passe à `annulee`.
- Le fichier `TACHES.md` cité dans le guide n'existe pas dans le kit : nous avons choisi nous-mêmes les noms et les signatures des classes et des fonctions.

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur (champ « nombre », champ « date ») se contournent facilement : on peut modifier la page avec les outils du navigateur ou envoyer la requête sans passer par le formulaire. Le serveur doit donc revérifier toutes les données. Ici, le formulaire est en texte libre pour pouvoir essayer des valeurs fausses comme « abc » ou « 10/04/2026 ».
2. (réponse d'Antonio)
3. Un ordre fixe (R1, R2, R3, R4) rend le résultat prévisible : un seul refus s'affiche, et c'est toujours le même pour une même saisie. Exemple : des couverts « abc » avec la date « 2026-02-30 » violent R1 et R2, mais seul R1 s'affiche. L'ordre est aussi nécessaire parce que R4 parcourt les jours de la période, ce qui n'a de sens que si les dates sont valides (R2).

### Niveau 2

1. 
2. 
3.