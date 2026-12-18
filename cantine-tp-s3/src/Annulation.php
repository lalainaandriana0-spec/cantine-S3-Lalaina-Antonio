<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * Règle R8 : annulation avec remboursement.
 *
 * Contrat : renvoie ['ok' => bool, 'message' => string].
 * En cas de refus, le message commence par « R8 : ». Rien n'est supprimé.
 */
final class Annulation
{
    /**
     * @return array{ok: bool, message: string}
     */
    public static function annuler(PDO $pdo, string $id, string $dateJour): array
    {
        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $reservation = $stmt->fetch();

        if ($reservation === false) {
            return ['ok' => false, 'message' => "R8 : la réservation n° $id n'existe pas."];
        }

        if ($reservation['statut'] === 'annulee') {
            return ['ok' => false, 'message' => "R8 : la réservation n° $id est déjà annulée."];
        }

        if (!Dates::estValide($dateJour)) {
            return ['ok' => false, 'message' => 'R8 : la date du jour est invalide (format AAAA-MM-JJ attendu).'];
        }

        $ecart = Dates::ecartJours($dateJour, (string) $reservation['date_debut']);
        if ($ecart < 0) {
            return ['ok' => false, 'message' => "R8 : la réservation n° $id a déjà commencé."];
        }

        $pourcentage = $ecart >= 7 ? 100 : ($ecart >= 3 ? 50 : 0);
        $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

        $stmt = $pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :date_annulation, remboursement = :remboursement
             WHERE id = :id"
        );
        $stmt->execute([
            ':date_annulation' => $dateJour,
            ':remboursement' => $remboursement,
            ':id' => $reservation['id'],
        ]);

        return [
            'ok' => true,
            'message' => "Réservation n° $id annulée. Remboursement : "
                . number_format($remboursement, 0, '', ' ') . " Ar ($pourcentage %).",
        ];
    }
}
