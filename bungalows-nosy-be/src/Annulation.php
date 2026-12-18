<?php
declare(strict_types=1);

namespace Bungalows;

final class Annulation
{
    /** Les dates sont déjà validées. */
    public static function calculer(string $arrivee, string $jour, int $net, int $verse): array
    {
        $joursAvant = Dates::ecartJours($jour, $arrivee);
        $facteur = TarificationNuits::coefficientSaison($arrivee) === 150 ? 2 : 1;

        $taux = match (true) {
            $joursAvant >= 14 * $facteur => 0,
            $joursAvant >= 7 * $facteur => 30,
            $joursAvant >= 2 * $facteur => 70,
            default => 100,
        };

        $penalite = intdiv($net * $taux + 50, 100);

        return [
            'jours_avant' => $joursAvant,
            'taux' => $taux,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }
}
