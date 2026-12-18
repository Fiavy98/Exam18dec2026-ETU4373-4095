<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use PDOException;
use Throwable;

/** Enregistre une réservation après avoir recalculé le devis sous verrou SQLite. */
final class Reservation
{
    /**
     * Vérifie et enregistre la demande dans une transaction IMMEDIATE.
     * Le tableau retourné contient soit les erreurs, soit l'identifiant et les montants enregistrés.
     */
    public static function enregistrer(PDO $db, array $demande, string $jour): array
    {
        $transactionOuverte = false;

        try {
            // Le verrou d'écriture est pris avant le contrôle de disponibilité.
            $db->exec('BEGIN IMMEDIATE');
            $transactionOuverte = true;

            $devis = Devis::calculerComplet($db, $demande, $jour);
            if ($devis['erreurs'] !== []) {
                $db->exec('ROLLBACK');
                $transactionOuverte = false;

                return ['succes' => false, 'erreurs' => $devis['erreurs']];
            }

            $montants = $devis['montants'];
            $requete = $db->prepare(
                'INSERT INTO reservation
                    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                     statut, net, taxe, verse, cree_le)
                 VALUES
                    (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                     :statut, :net, :taxe, :verse, :cree_le)'
            );
            $requete->execute([
                'id_bungalow' => (int) $demande['id_bungalow'],
                'nom_client' => trim((string) $demande['nom_client']),
                'email' => Devis::normaliserEmail((string) $demande['email']),
                'arrivee' => (string) $demande['arrivee'],
                'depart' => (string) $demande['depart'],
                'adultes' => (int) $demande['adultes'],
                'enfants' => (int) $demande['enfants'],
                'statut' => 'CONFIRMEE',
                'net' => $montants['net'],
                'taxe' => $montants['taxe'],
                'verse' => $montants['acompte'],
                'cree_le' => $jour,
            ]);

            $id = (int) $db->lastInsertId();
            $db->exec('COMMIT');
            $transactionOuverte = false;

            return [
                'succes' => true,
                'erreurs' => [],
                'id' => $id,
                'montants' => $montants,
            ];
        } catch (PDOException $exception) {
            if ($transactionOuverte) {
                self::rollbackSilencieux($db);
            }

            $message = strtolower($exception->getMessage());
            if (str_contains($message, 'database is locked') || str_contains($message, 'database is busy')) {
                return [
                    'succes' => false,
                    'erreurs' => ['La base est occupée par une autre réservation. Réessayez dans un instant.'],
                ];
            }

            throw $exception;
        } catch (Throwable $exception) {
            if ($transactionOuverte) {
                self::rollbackSilencieux($db);
            }

            throw $exception;
        }
    }

    private static function rollbackSilencieux(PDO $db): void
    {
        try {
            $db->exec('ROLLBACK');
        } catch (Throwable) {
            // Préserve l'exception d'origine si SQLite refuse aussi le rollback.
        }
    }
}
