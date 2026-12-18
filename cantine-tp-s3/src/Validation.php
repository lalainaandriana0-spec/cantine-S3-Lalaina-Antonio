<?php

declare(strict_types=1);

namespace App;


final class Validation
{
    /**
     * R1 : nom, couverts, menu.
     *
     * @param string[] $codesMenus codes des menus qui existent dans la table menus
     */
    public static function verifierSaisies(string $client, string $menu, string $couverts, array $codesMenus): ?string
    {
        return null;
    }

    public static function verifierDates(string $dateDebut, string $dateFin): ?string
    {
        return null;
    }
}