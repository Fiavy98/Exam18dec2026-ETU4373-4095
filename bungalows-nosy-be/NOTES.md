# Notes du binôme

**Binôme :** ANDRIAMITSINJO Maintso Fiavy Miroso (A) et RAMAROHAJAINA Eddy Ammi Prospere (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

## Architecture choisie

- `Base.php` : ouvre la base SQLite et initialise son schéma et ses données de démonstration.
- `Dates.php` : valide, compare et parcourt les dates des séjours.
- `ValidationDemande.php` : vérifie les dates, la capacité, les adultes et la durée maximale.
- `Disponibilite.php` : compte les réservations confirmées et fermetures qui chevauchent le séjour.
- `TarificationNuits.php` : calcule les prix par nuit, les saisons, le week-end et le minimum de séjour.
- `Devis.php` : assemble validation, disponibilité, tarif, remise, taxe et acompte.
- `Reservation.php` : recalcule le devis et enregistre la réservation dans une transaction immédiate.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Deux séjours dont l'un finit le jour où l'autre commence (10→14 et 14→16) | Ils sont compatibles : arrivée incluse, départ exclu. Le chevauchement exige `arrivee_existante < depart_demandé` et `depart_existante > arrivee_demandée`. | SQLite en mémoire : Ylang 13–15 janvier compte les réservations en conflit ; 16–18 janvier, juste après le départ du 16, est libre. Vanille du 2 au 4 mars est refusé pendant la fermeture, 27 février–1er mars et 8–10 mars sont libres. |
| 2| R8–R10 | Faly a 5 séjours terminés, mais le séjour demandé dure 7 nuits en basse saison | La fidélité à 8 % ne se cumule pas avec la remise de durée à 10 % ; seule la remise de durée est appliquée. Toute nuit haute saison exclut la fidélité. | Tests CLI : Faly à 7 nuits = durée 10 % ; Faly à 5 nuits en basse saison = fidélité 8 % ; Faly à 5 nuits avec haute saison = aucune remise fidélité. |
| 3 | R15 | Refus métier ou erreur d’insertion après l’ouverture du verrou | La transaction est annulée avant le retour ou la propagation de l’erreur ; la connexion peut ensuite traiter une nouvelle demande. Un verrou déjà détenu produit un refus lisible sans insertion. | Tests SQLite : doublon et minimum refusés ; déclencheur de test provoquant une erreur puis nouvelle réservation acceptée ; seconde connexion refusée sous verrou puis reprise après libération. |
| 4 | R9 | Une réservation terminée est enregistrée sans courriel | Un courriel vide n’identifie personne et ne doit pas transmettre de remise fidélité à un autre client sans courriel. | Test SQLite en mémoire : une réservation confirmée sans courriel est exclue du compteur ; les comptes Rakoto et Faly restent inchangés. |
## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
