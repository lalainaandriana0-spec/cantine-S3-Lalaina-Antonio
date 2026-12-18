<?php

declare(strict_types=1);

namespace App;

/**
 * Règles R5, R6, R7 : calcul du montant. Tout en entiers (Ariary), division entière.
 */
final class Tarif
{
    /**
     * Ordre : base, majoration, remise, arrondi.
     *
     * @param int $prixCouvert prix d'un couvert (table menus)
     * @param int $couverts    couverts par jour
     * @param int $nombreJours durée, premier et dernier jour compris
     * @param int $ecart       jours entre la date du jour et le premier jour
     */
    public static function calculerMontant(int $prixCouvert, int $couverts, int $nombreJours, int $ecart): int
    {
        $repas = $couverts * $nombreJours;

        // R5 : base, puis majoration express de 10 % si l'écart est de 2 à 4 jours.
        $montant = $repas * $prixCouvert;
        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant * 10, 100);
        }

        // R6 : remise de 10 % du montant après majoration si repas >= 100.
        if ($repas >= 100) {
            $montant -= intdiv($montant * 10, 100);
        }

        // R7 : arrondi à la centaine supérieure (un montant déjà rond ne change pas).
        return intdiv($montant + 99, 100) * 100;
    }
}
