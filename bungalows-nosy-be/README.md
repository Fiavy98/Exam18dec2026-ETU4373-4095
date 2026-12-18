# Bungalows de Nosy Be

Simulateur de devis, de réservation et d’annulation avec Flight PHP et SQLite.

## Démarrage

Depuis le dossier `bungalows-nosy-be`, avec PHP et l’extension PDO SQLite :

```bash
composer install
php -S localhost:8000 -t public
```

Ouvrir http://localhost:8000. SQLite initialise les données de démonstration au premier appel.

## Vérification

```bash
php concurrence.php
```

Le script utilise sa propre base SQLite temporaire. Les résultats des essais, la table d’annulation et les réponses figurent dans [NOTES.md](NOTES.md). Les [journaux](journal/) et les [captures](captures/) accompagnent le rendu.
