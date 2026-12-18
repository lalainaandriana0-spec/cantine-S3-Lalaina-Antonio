<?php

declare(strict_types=1);

namespace App;

/**
 * Règles R1 (saisies) et R2 (dates).
 *
 * Contrat : chaque méthode renvoie null si tout est correct,
 * ou le message de refus (qui commence par « R1 : » ou « R2 : »).
 */
final class Validation
{
    /**
     * R1 : nom de 1 à 40 caractères (espaces de début et de fin ignorés),
     * couverts entier de 1 à 50, menu existant.
     *
     * @param string[] $codesMenus codes des menus qui existent dans la table menus
     */
    public static function verifierSaisies(string $client, string $menu, string $couverts, array $codesMenus): ?string
    {
        $longueur = mb_strlen(trim($client));
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit compter de 1 à 40 caractères.';
        }

        if (preg_match('/^[0-9]+$/', $couverts) !== 1 || (int) $couverts < 1 || (int) $couverts > 50) {
            return 'R1 : le nombre de couverts par jour doit être un entier de 1 à 50.';
        }

        if (!in_array($menu, $codesMenus, true)) {
            return "R1 : le menu « $menu » n'existe pas.";
        }

        return null;
    }

    /**
     * R2 : deux dates AAAA-MM-JJ qui existent, fin pas avant le début, durée d'au plus 5 jours.
     */
    public static function verifierDates(string $dateDebut, string $dateFin): ?string
    {
        if (!Dates::estValide($dateDebut) || !Dates::estValide($dateFin)) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister.';
        }

        if ($dateFin < $dateDebut) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }

        if (Dates::nombreJours($dateDebut, $dateFin) > 5) {
            return 'R2 : la réservation ne peut pas dépasser 5 jours.';
        }

        return null;
    }
}
