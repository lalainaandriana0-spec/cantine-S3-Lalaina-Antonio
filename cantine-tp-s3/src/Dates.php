<?php

declare(strict_types=1);

namespace App;

use DateTime;

/**
 * Outils sur les dates au format AAAA-MM-JJ.
 * Aucune lecture de l'horloge : toutes les dates sont reçues en paramètre.
 */
final class Dates
{
    /**
     * Vrai seulement si le format est AAAA-MM-JJ strict ET que la date existe.
     */
    public static function estValide(string $date): bool
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) !== 1) {
            return false;
        }
        $d = DateTime::createFromFormat('!Y-m-d', $date);

        return $d !== false && $d->format('Y-m-d') === $date;
    }

    /**
     * Nombre de jours entre deux dates (négatif si la seconde est avant la première).
     */
    public static function ecartJours(string $depart, string $arrivee): int
    {
        $a = new DateTime($depart);
        $b = new DateTime($arrivee);

        return (int) $a->diff($b)->format('%r%a');
    }

    /**
     * Durée en jours, premier et dernier jour compris (même jour = 1).
     */
    public static function nombreJours(string $debut, string $fin): int
    {
        return self::ecartJours($debut, $fin) + 1;
    }

    /**
     * Liste des dates du début à la fin, incluses.
     *
     * @return string[]
     */
    public static function listerJours(string $debut, string $fin): array
    {
        $jours = [];
        $jour = new DateTime($debut);
        $dernier = new DateTime($fin);

        while ($jour <= $dernier) {
            $jours[] = $jour->format('Y-m-d');
            $jour->modify('+1 day');
        }

        return $jours;
    }
}
