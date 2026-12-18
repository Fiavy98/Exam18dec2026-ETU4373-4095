<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Calculs de remise, taxe et acompte du devis. */
final class Devis
{
    /** Normalise un courriel pour son enregistrement ou sa recherche. */
    public static function normaliserEmail(string $email): string
    {
        return strtolower(trim($email));
    }

    /** Compte les séjours confirmés terminés au jour simulé. */
    public static function compterSejoursTermines(PDO $db, string $email, string $jour): int
    {
        $requete = $db->prepare(
            "SELECT COUNT(*)
               FROM reservation
              WHERE LOWER(TRIM(email)) = :email
                AND statut = 'CONFIRMEE'
                AND depart <= :jour"
        );
        $requete->execute([
            'email' => self::normaliserEmail($email),
            'jour' => $jour,
        ]);

        return (int) $requete->fetchColumn();
    }

    /**
     * Calcule la remise la plus élevée, sans cumul. La durée est prioritaire en cas d'égalité.
     *
     * @return array{type: string, pourcentage: int, montant: int, net: int, sejours_termines: int}
     */
    public static function calculerRemise(
        PDO $db,
        string $email,
        string $jour,
        int $nuits,
        int $sousTotal,
        bool $auMoinsUneNuitHauteSaison
    ): array {
        if ($nuits < 0 || $sousTotal < 0) {
            throw new \InvalidArgumentException('Le nombre de nuits et le sous-total doivent être positifs ou nuls.');
        }

        $sejoursTermines = self::compterSejoursTermines($db, $email, $jour);
        $tauxDuree = match (true) {
            $nuits >= 14 => 15,
            $nuits >= 7 => 10,
            default => 0,
        };
        $tauxFidelite = $auMoinsUneNuitHauteSaison ? 0 : match (true) {
            $sejoursTermines >= 5 => 8,
            $sejoursTermines >= 2 => 5,
            default => 0,
        };

        if ($tauxFidelite > $tauxDuree) {
            $type = 'Fidélité';
            $taux = $tauxFidelite;
        } elseif ($tauxDuree > 0) {
            $type = 'Durée';
            $taux = $tauxDuree;
        } else {
            $type = 'Aucune';
            $taux = 0;
        }

        $montant = intdiv($sousTotal * $taux + 50, 100);

        return [
            'type' => $type,
            'pourcentage' => $taux,
            'montant' => $montant,
            'net' => $sousTotal - $montant,
            'sejours_termines' => $sejoursTermines,
        ];
    }

    /** Taxe de séjour sur les sept premières nuits, uniquement pour les adultes. */
    public static function calculerTaxe(int $adultes, int $nuits): int
    {
        if ($adultes < 0 || $nuits < 0) {
            throw new \InvalidArgumentException('Le nombre d’adultes et de nuits doit être positif ou nul.');
        }

        return 2000 * $adultes * min($nuits, 7);
    }

    /** Acompte : net intégral à moins de sept jours, sinon 30 % arrondis au millier supérieur. */
    public static function calculerAcompte(int $net, string $arrivee, string $jour): int
    {
        if ($net < 0) {
            throw new \InvalidArgumentException('Le net doit être positif ou nul.');
        }

        if (Dates::ecartJours($jour, $arrivee) < 7) {
            return $net;
        }

        return min($net, intdiv($net * 30 + 99999, 100000) * 1000);
    }

    /** @return array{taxe: int, total: int, acompte: int} */
    public static function calculerTotaux(
        int $adultes,
        int $nuits,
        int $net,
        string $arrivee,
        string $jour
    ): array {
        $taxe = self::calculerTaxe($adultes, $nuits);

        return [
            'taxe' => $taxe,
            'total' => $net + $taxe,
            'acompte' => self::calculerAcompte($net, $arrivee, $jour),
        ];
    }
}
