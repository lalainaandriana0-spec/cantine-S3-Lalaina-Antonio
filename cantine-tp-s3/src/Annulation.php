<?php

declare(strict_types=1);

namespace App;

use PDO;


final class Annulation
{
    /**
     * @return array{ok: bool, message: string}
     */
    public static function annuler(PDO $pdo, string $id, string $dateJour): array
    {
        return ['ok' => true, 'message' => ''];
    }
}