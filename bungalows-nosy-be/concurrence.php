<?php
declare(strict_types=1);

use Bungalows\Disponibilite;
use Bungalows\Reservation;

require __DIR__ . '/vendor/autoload.php';

$fichier = tempnam(sys_get_temp_dir(), 'bungalows-concurrence-');
if ($fichier === false) {
    throw new RuntimeException('Impossible de créer la base SQLite temporaire.');
}

$connexion1 = null;
$connexion2 = null;

try {
    $dsn = 'sqlite:' . $fichier;
    $connexion1 = new PDO($dsn, options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $connexion1->exec('PRAGMA foreign_keys = ON');
    $connexion1->exec((string) file_get_contents(__DIR__ . '/schema.sql'));
    $connexion1->exec(
        "INSERT INTO bungalow (id, nom, capacite, prix_base) VALUES (1, 'Test', 4, 100000)"
    );

    $connexion2 = new PDO($dsn, options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $connexion2->exec('PRAGMA foreign_keys = ON');

    $arrivee = '2027-04-10';
    $depart = '2027-04-13';
    $libre1 = Disponibilite::estDisponible($connexion1, 1, $arrivee, $depart);
    $libre2 = Disponibilite::estDisponible($connexion2, 1, $arrivee, $depart);

    if (!$libre1 || !$libre2) {
        throw new RuntimeException('Les deux connexions devaient lire le séjour comme libre.');
    }

    echo "Sans verrou : les deux connexions lisent le séjour comme libre.\n";

    $inserer = static function (PDO $db, string $nom) use ($arrivee, $depart): void {
        $requete = $db->prepare(
            "INSERT INTO reservation
                (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                 statut, net, taxe, verse, cree_le)
             VALUES (1, :nom, :email, :arrivee, :depart, 1, 0,
                     'CONFIRMEE', 300000, 0, 90000, '2026-12-18')"
        );
        $requete->execute([
            'nom' => $nom,
            'email' => strtolower(str_replace(' ', '.', $nom)) . '@test.invalid',
            'arrivee' => $arrivee,
            'depart' => $depart,
        ]);
    };

    $inserer($connexion1, 'Client A');
    $inserer($connexion2, 'Client B');

    $requete = $connexion1->prepare(
        "SELECT COUNT(*) FROM reservation
         WHERE id_bungalow = 1 AND statut = 'CONFIRMEE'
           AND arrivee < :depart AND depart > :arrivee"
    );
    $requete->execute(['depart' => $depart, 'arrivee' => $arrivee]);
    $nombre = (int) $requete->fetchColumn();

    if ($nombre !== 2) {
        throw new RuntimeException("Deux réservations étaient attendues, obtenu : $nombre.");
    }

    echo "Sans verrou : $nombre réservations confirmées occupent les mêmes nuits.\n";

    $connexion1->exec('DELETE FROM reservation');
    if (!Disponibilite::estDisponible($connexion1, 1, $arrivee, $depart)
        || !Disponibilite::estDisponible($connexion2, 1, $arrivee, $depart)) {
        throw new RuntimeException('Le scénario protégé devait commencer avec un séjour libre.');
    }

    echo "Protégé : les deux connexions repartent d’un séjour libre.\n";
    $connexion2->exec('PRAGMA busy_timeout = 100');
    $connexion1->exec('BEGIN IMMEDIATE');
    $inserer($connexion1, 'Client A verrou');

    $demande = [
        'id_bungalow' => 1,
        'nom_client' => 'Client B verrou',
        'email' => 'client.b.verrou@test.invalid',
        'arrivee' => $arrivee,
        'depart' => $depart,
        'adultes' => 1,
        'enfants' => 0,
    ];
    $pendantVerrou = Reservation::enregistrer($connexion2, $demande, '2026-12-18');
    $erreurVerrou = implode(' ', $pendantVerrou['erreurs']);

    if ($pendantVerrou['succes'] || !str_contains($erreurVerrou, 'base est occupée')) {
        $connexion1->exec('ROLLBACK');
        throw new RuntimeException('La tentative pendant le verrou devait être refusée pour base occupée.');
    }

    echo "Protégé : la seconde réservation est refusée pendant le verrou.\n";
    $connexion1->exec('COMMIT');

    $apresCommit = Reservation::enregistrer($connexion2, $demande, '2026-12-18');
    if ($apresCommit['succes']
        || !str_contains(implode(' ', $apresCommit['erreurs']), 'n’est pas disponible')) {
        throw new RuntimeException('Après le commit, le service devait détecter le séjour occupé.');
    }

    $requete->execute(['depart' => $depart, 'arrivee' => $arrivee]);
    $nombre = (int) $requete->fetchColumn();
    if ($nombre !== 1) {
        throw new RuntimeException("Une réservation confirmée était attendue, obtenu : $nombre.");
    }

    echo "Protégé : après le commit, l’occupation est détectée ; $nombre réservation confirmée.\n";
} finally {
    $requete = null;
    $connexion1 = null;
    $connexion2 = null;
    if (file_exists($fichier)) {
        unlink($fichier);
    }
}
