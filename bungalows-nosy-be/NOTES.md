# Notes du binôme

**Binôme :** ANDRIAMITSINJO Maintso Fiavy Miroso (B) et RAMAROHAJAINA Eddy Ammi Prospere (A)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) et intégration du devis | Disponibilité (R2) |
| 2 | Saisons, prix des nuits et séjour minimal (R5 à R7) | Remises, taxe et acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre et preuve de concurrence (R9, R15) |

## Architecture choisie

- `ValidationDemande` vérifie les dates par rapport au jour simulé, puis la durée, le nombre minimal d’adultes et la capacité du bungalow.
- `Disponibilite` compte en SQLite les nuits en conflit avec une réservation confirmée ou une fermeture du bungalow.
- `POST /devis` valide la demande, contrôle la disponibilité si elle est valide, puis affiche les refus ou le message « Demande acceptable ».
- `TarificationNuits` détermine la saison de chaque nuit, applique la majoration du vendredi et du samedi, puis retourne le détail, le sous-total et l’indicateur de haute saison.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Arrivée le jour simulé | Séjour accepté si le départ est strictement après l’arrivée | Jour et arrivée le 18/12/2026, départ le 19/12/2026 : OK |
| 2 | R3 | Nombre impair d’enfants | Cinq enfants occupent trois places | Vanille, 2 adultes et 5 enfants : refus (5 places pour 4) |
| 3 | R4 | Limite de durée | Un séjour peut durer jusqu’à 30 nuits | Baobab : 30 nuits acceptées, 31 refusées |
| 4 | R2 | Arrivée le jour d’un départ | Le jour du départ est exclu du séjour précédent | Ylang, arrivée le 16/01/2027 : acceptée après le départ du 16 janvier |
| 5 | R2 | Arrivée le jour de la réouverture | La date de fin d’une fermeture est le premier jour disponible | Vanille du 2 au 4 mars : refusée ; du 8 au 10 mars : acceptée |
| 6 | R5 | Haute saison à cheval sur deux années | Le 5 janvier est encore en haute saison ; le 6 janvier passe en basse saison | 5 janvier : 150 % ; 6 janvier : 100 % |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
