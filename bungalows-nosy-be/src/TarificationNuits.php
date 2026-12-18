<?php
declare(strict_types=1);

namespace Bungalows;

/** Prix par nuit et minimum de séjour (R5 à R7). */
final class TarificationNuits
{
    /** Coefficient saisonnier de la nuit, exprimé en pourcentage. */
    public static function coefficientSaison(string $nuit): int
    {
        $moisJour = substr($nuit, 5); // MM-JJ

        if (($moisJour >= '07-15' && $moisJour <= '09-15')
            || $moisJour >= '12-15'
            || $moisJour <= '01-05') {
            return 150;
        }

        if (($moisJour >= '05-01' && $moisJour <= '07-14')
            || ($moisJour >= '09-16' && $moisJour <= '11-30')) {
            return 120;
        }

        return 100;
    }

    /**
     * Calcule les prix de toutes les nuits et le minimum exigé pour le séjour.
     * Le départ est exclu du détail.
     *
     * @return array{detail: list<array{0: string, 1: int}>, nuits: int, sous_total: int, haute_saison: bool, coefficient_arrivee: int, minimum: int}
     */
    public static function calculer(int $prixBase, string $arrivee, string $depart): array
    {
        if ($prixBase < 0) {
            throw new \InvalidArgumentException('Le prix de base doit être positif ou nul.');
        }
        if (Dates::lire($arrivee) === null || Dates::lire($depart) === null || $depart <= $arrivee) {
            throw new \InvalidArgumentException('Les dates du séjour sont invalides.');
        }

        $detail = [];
        $sousTotal = 0;
        $hauteSaison = false;
        $periodeNoel = false;

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $saison = self::coefficientSaison($nuit);
            $hauteSaison = $hauteSaison || $saison === 150;
            $periodeNoel = $periodeNoel || self::estPeriodeNoel($nuit);
            $jourSemaine = (int) Dates::lire($nuit)->format('N');
            $weekEnd = ($jourSemaine === 5 || $jourSemaine === 6) ? 120 : 100;
            $prix = intdiv($prixBase * $saison * $weekEnd + 5000, 10000);
            $detail[] = [$nuit, $prix];
            $sousTotal += $prix;
        }

        return [
            'detail' => $detail,
            'nuits' => count($detail),
            'sous_total' => $sousTotal,
            'haute_saison' => $hauteSaison,
            'coefficient_arrivee' => self::coefficientSaison($arrivee),
            'minimum' => $periodeNoel ? 5 : ($hauteSaison ? 3 : 1),
        ];
    }

    private static function estPeriodeNoel(string $nuit): bool
    {
        $moisJour = substr($nuit, 5);
        return $moisJour >= '12-24' || $moisJour <= '01-01';
    }
}
