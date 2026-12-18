<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    /** Enregistre l’annulation d’un séjour confirmé en conservant sa ligne. */
    public static function enregistrer(PDO $db, int $id, string $jour): array
    {
        if (str_contains($jour, "\0") || str_starts_with($jour, '0000-') || Dates::lire($jour) === null) {
            return ['succes' => false, 'erreurs' => ['La date d’annulation est invalide.']];
        }

        $requete = $db->prepare('SELECT arrivee, depart, statut, net, verse FROM reservation WHERE id = :id');
        $requete->execute(['id' => $id]);
        $reservation = $requete->fetch();
        $requete->closeCursor();

        if ($reservation === false) {
            return ['succes' => false, 'erreurs' => ['Réservation inconnue.']];
        }
        if ($reservation['statut'] === 'ANNULEE') {
            return ['succes' => false, 'erreurs' => ['Cette réservation est déjà annulée.']];
        }
        if ($jour >= $reservation['depart']) {
            return ['succes' => false, 'erreurs' => ['Le séjour est terminé.']];
        }

        $montants = self::calculer(
            $reservation['arrivee'],
            $jour,
            (int) $reservation['net'],
            (int) $reservation['verse']
        );
        $miseAJour = $db->prepare(
            "UPDATE reservation
             SET statut = 'ANNULEE', penalite = :penalite,
                 remboursement = :remboursement, annulee_le = :jour
             WHERE id = :id AND statut = 'CONFIRMEE'"
        );
        $miseAJour->execute([
            'penalite' => $montants['penalite'],
            'remboursement' => $montants['remboursement'],
            'jour' => $jour,
            'id' => $id,
        ]);

        if ($miseAJour->rowCount() !== 1) {
            return ['succes' => false, 'erreurs' => ['Cette réservation est déjà annulée.']];
        }

        return ['succes' => true, 'montants' => $montants];
    }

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
