<?php
declare(strict_types=1);

namespace Bungalows;

final class TarificationNuits
{
    /** La nuit est une date déjà validée au format AAAA-MM-JJ. */
    public static function coefficientSaison(string $nuit): int
    {
        $moisJour = substr($nuit, 5);

        if (
            ($moisJour >= '07-15' && $moisJour <= '09-15')
            || $moisJour >= '12-15'
            || $moisJour <= '01-05'
        ) {
            return 150;
        }

        if (
            ($moisJour >= '05-01' && $moisJour <= '07-14')
            || ($moisJour >= '09-16' && $moisJour <= '11-30')
        ) {
            return 120;
        }

        return 100;
    }

    public static function calculerNuits(int $prixBase, string $arrivee, string $depart): array
    {
        $detail = [];
        $sousTotal = 0;
        $hauteSaison = false;
        $minimum = 1;

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $saison = self::coefficientSaison($nuit);
            $jourSemaine = (int) Dates::lire($nuit)->format('N');
            $weekEnd = ($jourSemaine === 5 || $jourSemaine === 6) ? 120 : 100;
            $prix = intdiv($prixBase * $saison * $weekEnd + 5000, 10000);
            $moisJour = substr($nuit, 5);
            if ($moisJour >= '12-24' || $moisJour === '01-01') {
                $minimum = 5;
            } elseif ($saison === 150) {
                $minimum = max($minimum, 3);
            }

            $detail[] = [$nuit, $prix];
            $sousTotal += $prix;
            $hauteSaison = $hauteSaison || $saison === 150;
        }

        return [
            'nuits' => count($detail),
            'detail' => $detail,
            'sous_total' => $sousTotal,
            'haute_saison' => $hauteSaison,
            'minimum' => $minimum,
        ];
    }
}
