<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Calculs de remise, taxe et acompte du devis. */
final class Devis
{
    /** Valide la demande, contrôle disponibilité/minimum et calcule tous les montants. */
    public static function calculerComplet(PDO $db, array $demande, string $jour): array
    {
        $requete = $db->prepare('SELECT capacite, prix_base FROM bungalow WHERE id = :id');
        $requete->execute(['id' => (int) $demande['id_bungalow']]);
        $bungalow = $requete->fetch();
        $erreurs = [];
        $tarification = null;

        if ($bungalow === false) {
            $erreurs = ValidationDemande::validerDates(
                (string) $demande['arrivee'],
                (string) $demande['depart'],
                $jour
            );
            if ($erreurs === []) {
                $erreurs[] = 'Le bungalow demandé n’existe pas.';
            }
        } else {
            $erreurs = ValidationDemande::valider(
                (string) $demande['arrivee'],
                (string) $demande['depart'],
                $jour,
                (int) $demande['adultes'],
                (int) $demande['enfants'],
                (int) $bungalow['capacite']
            );

            if ($erreurs === []) {
                if (!Disponibilite::estDisponible(
                    $db,
                    (int) $demande['id_bungalow'],
                    (string) $demande['arrivee'],
                    (string) $demande['depart']
                )) {
                    $erreurs[] = 'Ce bungalow n’est pas disponible pour ces dates.';
                }

                $tarification = TarificationNuits::calculer(
                    (int) $bungalow['prix_base'],
                    (string) $demande['arrivee'],
                    (string) $demande['depart']
                );
                if ($tarification['nuits'] < $tarification['minimum']) {
                    $erreurs[] = 'Le séjour doit durer au moins ' . $tarification['minimum'] . ' nuits pour ces dates.';
                }
            }
        }

        if ($erreurs !== [] || $tarification === null) {
            return [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'montants' => null,
            ];
        }

        $remise = self::calculerRemise(
            $db,
            (string) $demande['email'],
            $jour,
            $tarification['nuits'],
            $tarification['sous_total'],
            $tarification['haute_saison']
        );
        $totaux = self::calculerTotaux(
            (int) $demande['adultes'],
            $tarification['nuits'],
            $remise['net'],
            (string) $demande['arrivee'],
            $jour
        );

        return [
            'erreurs' => [],
            'lignes' => [
                ['Nombre de nuits', $tarification['nuits'] . ' nuits'],
                ['Sous-total', $tarification['sous_total']],
                ['Remise ' . $remise['type'] . ' (' . $remise['pourcentage'] . ' %)', $remise['montant']],
                ['Net', $remise['net']],
                ['Taxe de séjour (sur place)', $totaux['taxe']],
                ['Total', $totaux['total']],
                ['Acompte', $totaux['acompte']],
            ],
            'detail' => $tarification['detail'],
            'montants' => [
                'nuits' => $tarification['nuits'],
                'sous_total' => $tarification['sous_total'],
                'remise' => $remise['montant'],
                'type_remise' => $remise['type'],
                'pourcentage_remise' => $remise['pourcentage'],
                'net' => $remise['net'],
                'taxe' => $totaux['taxe'],
                'total' => $totaux['total'],
                'acompte' => $totaux['acompte'],
                'haute_saison' => $tarification['haute_saison'],
                'coefficient_arrivee' => $tarification['coefficient_arrivee'],
            ],
        ];
    }

    /** Normalise un courriel pour son enregistrement ou sa recherche. */
    public static function normaliserEmail(string $email): string
    {
        return strtolower(trim($email));
    }

    /** Compte les séjours confirmés terminés au jour simulé. */
    public static function compterSejoursTermines(PDO $db, string $email, string $jour): int
    {
        $emailNormalise = self::normaliserEmail($email);
        if ($emailNormalise === '') {
            return 0;
        }

        $requete = $db->prepare(
            "SELECT COUNT(*)
               FROM reservation
              WHERE LOWER(TRIM(email)) = :email
                AND statut = 'CONFIRMEE'
                AND depart <= :jour"
        );
        $requete->execute([
            'email' => $emailNormalise,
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
        if (Dates::lire($arrivee) === null || Dates::lire($jour) === null) {
            throw new \InvalidArgumentException('La date d’arrivée ou le jour simulé est invalide.');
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
