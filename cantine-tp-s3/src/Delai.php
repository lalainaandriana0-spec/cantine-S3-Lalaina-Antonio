<?php

declare(strict_types=1);

namespace App;

/**
 * Règle R3 : délai de préparation.
 */
final class Delai
{
    /**
     * Le premier jour doit tomber au moins 2 jours après la date du jour.
     * Renvoie null si accepté, sinon le message de refus (« R3 : ... »).
     */
    public static function verifier(string $dateJour, string $dateDebut): ?string
    {
        if (!Dates::estValide($dateJour)) {
            return 'R3 : la date du jour est invalide (format AAAA-MM-JJ attendu).';
        }

        if (Dates::ecartJours($dateJour, $dateDebut) < 2) {
            return 'R3 : le premier jour doit tomber au moins 2 jours après la date du jour.';
        }

        return null;
    }
}
