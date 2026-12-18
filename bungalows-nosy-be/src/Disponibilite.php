<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Vérification des nuits occupées ou fermées pour un bungalow. */
final class Disponibilite
{
    /**
     * Compte les réservations confirmées et les fermetures qui chevauchent le séjour.
     * L'arrivée est incluse et le départ exclu. Une réservation peut être ignorée
     * (par exemple lors d'une modification), mais les fermetures restent comptées.
     */
    public static function compterConflits(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationIgnoree = null
    ): int {
        $sql = <<<'SQL'
            SELECT
                (SELECT COUNT(*)
                   FROM reservation
                  WHERE id_bungalow = :id_bungalow_reservation
                    AND statut = 'CONFIRMEE'
                    AND arrivee < :depart_demande_reservation
                    AND depart > :arrivee_demandee_reservation
                    AND (:id_ignore IS NULL OR id <> :id_ignore))
              + (SELECT COUNT(*)
                   FROM fermeture
                  WHERE id_bungalow = :id_bungalow_fermeture
                    AND debut < :depart_demande_fermeture
                    AND fin > :arrivee_demandee_fermeture) AS conflits
            SQL;

        $requete = $db->prepare($sql);
        $requete->execute([
            'id_bungalow_reservation' => $idBungalow,
            'depart_demande_reservation' => $depart,
            'arrivee_demandee_reservation' => $arrivee,
            'id_ignore' => $idReservationIgnoree,
            'id_bungalow_fermeture' => $idBungalow,
            'depart_demande_fermeture' => $depart,
            'arrivee_demandee_fermeture' => $arrivee,
        ]);

        return (int) $requete->fetchColumn();
    }

    public static function estDisponible(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationIgnoree = null
    ): bool {
        return self::compterConflits($db, $idBungalow, $arrivee, $depart, $idReservationIgnoree) === 0;
    }
}
