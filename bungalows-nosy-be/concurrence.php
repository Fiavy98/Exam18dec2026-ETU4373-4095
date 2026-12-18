<?php
declare(strict_types=1);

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

    echo "Base temporaire prête ; deux connexions PDO distinctes sont ouvertes.\n";
} finally {
    $connexion1 = null;
    $connexion2 = null;
    if (file_exists($fichier)) {
        unlink($fichier);
    }
}
