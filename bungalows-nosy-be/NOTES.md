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

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |
| 1 | R2 | Deux séjours dont l'un finit le jour où l'autre commence (10→14 et 14→16) | Ils sont compatibles : arrivée incluse, départ exclu. Le chevauchement exige `arrivee_existante < depart_demandé` et `depart_existante > arrivee_demandée`. | SQLite en mémoire : Ylang 13–15 janvier compte les réservations en conflit ; 16–18 janvier, juste après le départ du 16, est libre. Vanille du 2 au 4 mars est refusé pendant la fermeture, 27 février–1er mars et 8–10 mars sont libres. |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
