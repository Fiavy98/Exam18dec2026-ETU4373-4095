# Journal de bord individuel

**Nom et prénom :** ANDRIAMITSINJO Maintso Fiavy Miroso
**Numéro étudiant :** ETU4373
**Binôme avec :** RAMAROHAJAINA Eddy Ammi Prospere (ETU004095)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11h15 | 0 | Initialisation du journal | `1061ba2` | Présence des journaux individuels dans le dépôt. | |
| 2 | 18/12 11h25 | 0 | Initialisation de NOTES.md | `3632893` | Présence du fichier de notes dans le dépôt. | |
| 3 | 18/12 12h01 | 1 | Disponibilité (R2) | `0dd4719` | Chevauchement et fermeture refusés ; départ et réouverture libres ; réservation annulée et ID ignorés | Comptage des deux types de conflits dans un SELECT paramétré |
| 4 | 18/12 12h29 | 1 | Disponibilité dans le devis et essais croisés | `7f4c2d1` | Séjour occupé refusé ; réouverture acceptée ; demande invalide refusée avant R2 | Réponses HTTP 200 pour les trois cas ; validation exécutée avant le contrôle R2|
| 5 | 18/12 12h36 | 2 | Remises et fidélité (R8 à R10) | `4f024de` | Seuils de durée vérifiés ; fidélité appliquée en basse saison et exclue en haute saison | Tests SQLite en mémoire réussis|
| 6 | 18/12 12h51 | 2 | Taxe et acompte (R11, R12) | `112fa55` | Taxe plafonnée après 7 nuits ; acompte testé à 6/7 jours, avec plafond et arrondi | Tests SQLite en mémoire réussis |
| 7 | 18/12 13h05 | 2 | Devis complet et séjour minimal (R5 à R12) |`58ef578` | Scénarios de devis conformes ; minimum saisonnier et refus cumulés vérifiés | Calcul complet raccordé à `POST /devis` |
| 8 | 18/12 13h24 | 3 | Réservation sous transaction (R15) |`d644745`| Réservation acceptée ; doublon et verrou refusés ; rollback suivi d’une nouvelle tentative réussie | `BEGIN IMMEDIATE` avant recalcul et insertion ; courriel normalisé |
| 9 | 18/12 14h29 | 2 | Validation défensive des dates tarifées | `375ebec` | Garde ajoutée contre dates invalides et séjour inversé ; test ciblé non exécuté | Sécurise l’appel direct à la tarification |
| 10 | 18/12 14h35 | 2 | Validation des dates de l’acompte (R12) | `962fbb8`| Seuils 6/7 jours inchangés ; dates invalides refusées proprement | `php -l` et tests ciblés réussis |
| 11 | 18/12 14h55 | 2 | Courriel vide et remise de fidélité (R9) | `85e3d62`| Courriel vide ignoré ; départ au jour simulé inclus, futur/annulé exclus ; casse/espaces ignorés | Tests SQLite en mémoire réussis |
| 12 | 18/12 15h16 | 3 | Route `POST /reserver` (3.2) | `7533295` | Vanille réservée ; même demande refusée au second envoi | Essai HTTP local ; réservation de test supprimée |
| 13 | 18/12 15h21 | 3 | Bouton de réservation après devis valide (3.2) | `ed2f764` | Devis valide : bouton affiché ; capacité dépassée : bouton absent | Essais HTTP locaux réussis |
| 14 | 18/12 15h40 | 3 | Vérification intégrée de la réservation et de l’annulation (3.2) | `0151bfe` | Montants recalculés ; doublon refusé ; réservation annulée puis créneau repris | Essais HTTP avec les routes de B et A ; séjour annulé exclu de la fidélité |
| 15 | 18/12 15h46 | 3 | Préparation de la base temporaire pour la preuve de concurrence (3.3) | `1f7b08a` | Schéma minimal initialisé ; deux connexions PDO ouvertes sur le même fichier | Première étape ; scénarios de concurrence à ajouter |
| 16 | 18/12 15h57 | 3 | Scénario sans verrou de la preuve de concurrence (3.3) | `c2b7a60` | Deux connexions lisent « libre », puis deux réservations concurrentes sont insérées | Script exécuté deux fois ; 2 réservations constatées à chaque exécution |
| 17 | 18/12 16h06 | 3 | Scénario avec verrou de la preuve de concurrence (3.3) | `37c3ff4` | Le second client est bloqué, puis son nouvel essai voit l’occupation ; une réservation confirmée reste | Deux exécutions réussies ; comptes finaux 2 puis 1 |
| 18 | 18/12 16h23 | 3 | Bonus B : déclencheur contre les chevauchements | `878f539` | Premier INSERT direct accepté ; second refusé avec `CHEVAUCHEMENT` | Essai sur base temporaire ; une ligne conservée |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `9582370` | Validation R1/R3/R4 relue : dates contrôlées avant calcul, capacité des enfants arrondie au supérieur et limite de 30 nuits appliquée ; pas de correction relevée. | Aucune correction requise |
| 2 | `0dc5a80` | Vérification technique du devis intégré. La tarification de A et les montants de B sont cohérents sur les neuf devis de l’énoncé. | 16 tests HTTP réussis sur la version commune. |
| 3 | `86644b8` | L’essai intégré consigné par Fiavy confirme que l’annulation libère le créneau, qui peut ensuite être réservé à nouveau. | `0151bfe` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `1c68a2c` |
| 2 | `niveau-2` | `0dc5a80` |
| 3 | `niveau-3` | `259bcc5` (étiquette commune) |
