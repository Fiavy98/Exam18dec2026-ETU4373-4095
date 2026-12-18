# Notes du binôme

**Binôme :** ANDRIAMITSINJO Maintso Fiavy Miroso (B) et RAMAROHAJAINA Eddy Ammi Prospere (A)
**Groupe / classe :** A s5 P18

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) et intégration du devis | Disponibilité (R2) |
| 2 | Saisons, prix des nuits et séjour minimal (R5 à R7) | Remises, taxe et acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre et preuve de concurrence (R9, R15) |

## Architecture choisie

- `ValidationDemande` vérifie les dates par rapport au jour simulé, puis la durée, le nombre minimal d’adultes et la capacité du bungalow.
- `Disponibilite` compte en SQLite les nuits en conflit avec une réservation confirmée ou une fermeture du bungalow.
- `POST /devis` valide la demande, contrôle la disponibilité si elle est valide, puis affiche les refus ou les montants calculés.
- `TarificationNuits` détermine la saison de chaque nuit, applique la majoration du vendredi et du samedi, puis retourne le détail, le sous-total et l’indicateur de haute saison.
- `Devis` assemble les validations, la disponibilité, le prix des nuits, les remises, la taxe et l’acompte.
- `Reservation` recalcule le devis et enregistre la réservation et son acompte sous une transaction SQLite ouverte par `BEGIN IMMEDIATE`.
- `Annulation` calcule la pénalité, le remboursement et le reste dû à partir du net, du versement et de la saison de la nuit d’arrivée. La route `POST /annuler/@id` conserve la réservation et enregistre son statut annulé, les montants et la date.

## Bonus B — déclencheur de chevauchement

Le déclencheur `reservation_sans_chevauchement` bloque tout INSERT d’une réservation confirmée qui chevauche une réservation confirmée du même bungalow, avec l’erreur `CHEVAUCHEMENT`. Il protège l’écriture même si elle vient d’un INSERT direct ; la transaction `BEGIN IMMEDIATE` reste nécessaire pour grouper le contrôle de disponibilité, le calcul métier et l’insertion.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Arrivée le jour simulé | Séjour accepté si le départ est strictement après l’arrivée | Jour et arrivée le 18/12/2026, départ le 19/12/2026 : OK |
| 2 | R3 | Nombre impair d’enfants | Cinq enfants occupent trois places | Vanille, 2 adultes et 5 enfants : refus (5 places pour 4) |
| 3 | R4 | Limite de durée | Un séjour peut durer jusqu’à 30 nuits | Baobab : 30 nuits acceptées, 31 refusées |
| 4 | R2 | Arrivée le jour d’un départ | Le jour du départ est exclu du séjour précédent | Ylang, arrivée le 16/01/2027 : acceptée après le départ du 16 janvier |
| 5 | R2 | Arrivée le jour de la réouverture | La date de fin d’une fermeture est le premier jour disponible | Vanille du 2 au 4 mars : refusée ; du 8 au 10 mars : acceptée |
| 6 | R5 | Haute saison à cheval sur deux années | Le 5 janvier est encore en haute saison ; le 6 janvier passe en basse saison | 5 janvier : 150 % ; 6 janvier : 100 % |
| 7 | R7 | Séjour du 20 au 24 décembre 2027 | Le départ le 24 exclut la nuit du 24. Le minimum est de 3 nuits en haute saison. | Vanille avec 2 adultes : 4 nuits acceptées dans le devis. |
| 8 | R8–R10 | Faly a 5 séjours terminés, mais le séjour demandé dure 7 nuits en basse saison | La fidélité à 8 % ne se cumule pas avec la remise de durée à 10 % ; seule la remise de durée est appliquée. Toute nuit haute saison exclut la fidélité. | Tests CLI : Faly à 7 nuits = durée 10 % ; Faly à 5 nuits en basse saison = fidélité 8 % ; Faly à 5 nuits avec haute saison = aucune remise fidélité. |
| 9 | R9 | Une réservation terminée est enregistrée sans courriel | Un courriel vide n’identifie personne et ne doit pas transmettre de remise fidélité à un autre client sans courriel. | Test SQLite en mémoire : une réservation confirmée sans courriel est exclue du compteur ; les comptes Rakoto et Faly restent inchangés. |

## Table de décision de l'annulation

La saison se détermine à partir de la nuit d’arrivée. Le nombre de jours se calcule de la date d’annulation à l’arrivée. Une valeur négative signifie que l’arrivée est passée.

| Pénalité sur le net | Jours avant l’arrivée hors haute saison | Jours avant l’arrivée en haute saison |
|---:|---|---|
| 0 % | 14 et plus | 28 et plus |
| 30 % | 7 à 13 | 14 à 27 |
| 70 % | 2 à 6 | 4 à 13 |
| 100 % | 0 ou 1, ou arrivée passée | 0 à 3, ou arrivée passée |

Une annulation le jour du départ ou après est refusée. La pénalité est arrondie à l’ariary le plus proche, avec 0,5 arrondi vers le haut. Le remboursement vaut le maximum entre 0 et le montant versé moins la pénalité. Le reste dû vaut le maximum entre 0 et la pénalité moins le montant versé.

## Réponses aux questions

1. Deux séjours se chevauchent quand l’arrivée du premier est strictement avant le départ du second et que l’arrivée du second est strictement avant le départ du premier. Les quatre cas du tableau donnent respectivement non, oui, oui et oui.
2. Un client qui part le 14 janvier libère le bungalow dans la journée. Un autre peut s’installer après le ménage et y passer la nuit du 14. Les deux clients n’occupent aucune nuit en commun.
3. Dans le cas C, Faly pourrait obtenir 8 % de fidélité, mais la remise de durée de 10 % est plus avantageuse. On applique une seule remise. Dans le cas E, la présence d’au moins une nuit en haute saison rend la fidélité inapplicable dès le départ.
4. La taxe s’applique aux sept premières nuits et aux adultes. Pour deux adultes et quatorze nuits, le calcul est de 7 × 2 × 2 000 Ar, soit 28 000 Ar.
5. Le 14 juillet est en moyenne saison et le 15 juillet en haute saison. À 13 jours, le barème hors haute saison applique 30 %. Avec les seuils doublés, 13 jours correspondent au palier de 4 à 13 jours et donnent 70 %.
6. Supprimer la ligne ferait perdre l’historique du séjour et la trace financière de l’annulation, dont le montant versé et le remboursement. Le statut ANNULEE libère le créneau tout en conservant ces informations.
7. Sans verrou, A lit « libre », B lit « libre », A insère, puis B insère sur la base de sa première lecture. Avec BEGIN IMMEDIATE, la seconde connexion ne peut pas commencer sa transaction d’écriture tant que la première la détient. Une nouvelle tentative effectuée après le commit relit la disponibilité et voit le créneau occupé.

## Bogue le plus instructif

Un séjour de trois nuits en février pouvait produire un avertissement au calcul du devis.
La variable du séjour minimal n’était initialisée que si une nuit déclenchait un seuil de haute saison.
La lecture de cette variable restait donc possible sans valeur en basse ou moyenne saison.
Le correctif initialise le minimum à une nuit avant de parcourir le séjour, puis le relève si une nuit l’exige.
Le devis de Vanille du 4 au 7 février a ensuite donné 612 000 Ar de sous-total et le séjour de trois nuits à Noël a bien été refusé.

## Captures du rendu

- [Devis](captures/01-devis.png)
- [Refus de capacité](captures/02-refus.png)
- [Réservation confirmée](captures/03-reservation.png)
- [Annulation](captures/04-annulation.png)
