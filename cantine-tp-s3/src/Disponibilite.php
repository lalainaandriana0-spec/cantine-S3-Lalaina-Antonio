<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * Règle R4 : la cuisine sert au plus 120 couverts par jour.
 */
final class Disponibilite
{
    private const MAX_COUVERTS_PAR_JOUR = 120;

    /**
     * Pour chaque jour de la période : couverts déjà réservés (réservations confirmées
     * uniquement) + couverts demandés <= 120. Un seul jour en dépassement refuse tout.
     */
    public static function verifier(PDO $pdo, string $dateDebut, string $dateFin, int $couverts): ?string
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0) FROM reservations
             WHERE statut = 'confirmee' AND date_debut <= :jour AND date_fin >= :jour"
        );

        foreach (Dates::listerJours($dateDebut, $dateFin) as $jour) {
            $stmt->execute([':jour' => $jour]);
            $dejaReserves = (int) $stmt->fetchColumn();

            if ($dejaReserves + $couverts > self::MAX_COUVERTS_PAR_JOUR) {
                return "R4 : le $jour, la cuisine ne peut pas servir $couverts couverts de plus ("
                    . "$dejaReserves déjà réservés, maximum " . self::MAX_COUVERTS_PAR_JOUR . ').';
            }
        }

        return null;
    }
}
