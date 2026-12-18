<?php
declare(strict_types=1);

namespace Bungalows;

final class ValidationDemande
{
    public static function validerDates(
        string $arrivee,
        string $depart,
        string $jour
    ): array {
        if (!self::dateValide($arrivee) || !self::dateValide($depart) || !self::dateValide($jour)) {
            return ['Date invalide. Utilisez le format AAAA-MM-JJ.'];
        }

        if ($arrivee < $jour) {
            return ['L’arrivée ne peut pas être dans le passé.'];
        }

        if ($depart <= $arrivee) {
            return ['Le départ doit être après l’arrivée.'];
        }

        return [];
    }

    private static function dateValide(string $date): bool
    {
        return preg_match('/\A(?!0000)[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $date) === 1
            && Dates::lire($date) !== null;
    }
}