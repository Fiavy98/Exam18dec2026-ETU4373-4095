# Journal de bord individuel

**Nom et prénom :** RAMAROHAJAINA Eddy Ammi Prospere
**Numéro étudiant :** ETU4095
**Binôme avec :** ANDRIAMITSINJO Maintso Fiavy Miroso (ETU4373)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11h42 | 0 | Vérification du démarrage et préparation de mes journaux | `650bbce` | PHP 8.2, PDO SQLite, dépendances Composer et accueil HTTP 200 avec Vanille et le 18/12/2026 | Les fichiers des deux étudiants existaient déjà dans `journal/`. Leur création figure dans `1061ba2`, au nom de Fiavy98. |
| 2 | 18/12 11h58 | 1 | Validation des dates (R1) | `20a7640` | 30 février et format incomplet refusés ; départ égal à l’arrivée et arrivée passée refusés ; arrivée le jour même acceptée | Tests directs de ValidationDemande |
| 3 | 18/12 12h11 | 1 | Capacité, adulte et durée (R3, R4) | `9582370` | Vanille 2/4 acceptée, 2/5 refusée ; 30 nuits acceptées, 31 refusées ; trois refus cumulés | Une date invalide produit un seul message |
| 4 | 18/12 12h25 | 1 | Intégration de la validation et de la disponibilité dans `POST /devis` | `fb7e2ee` | 23 requêtes HTTP réussies : demande acceptable, saisie conservée, dates invalides, capacité, durée, occupation, fermeture et réouverture | Contrôle de disponibilité intégré depuis le commit `0dd4719` de Fiavy98. |
| 5 | 18/12 12h41 | 2 | Détermination des saisons (R5) | `59f3f21` | 14 dates limites vérifiées, dont 14/15 juillet, 5/6 janvier et le passage au Nouvel An | Les bornes de chaque saison sont incluses |
| 6 | 18/12 12h59 | 2 | Prix des nuits et majoration du week-end (R6) | `2596b7b` | Vanille 4→7 février : 612 000 Ar ; vendredi 16 juillet : 324 000 Ar ; base de 1 Ar en haute saison : 2 Ar | Le sous-total additionne les prix arrondis de chaque nuit |
| 7 | 18/12 13h10 | 2 | Séjour minimal et détail des nuits (R7) | `ebe2fe9` | 10 essais HTTP réussis après correction, dont le refus pour 5 nuits à Noël, le refus pour 3 nuits en haute saison, le départ le 24 accepté, le sous-total de 612 000 Ar et le cumul des deux refus | Le minimum est initialisé à 1 nuit pour les séjours en basse ou moyenne saison. |
| 8 | 18/12 13h48 | 3 | Table de décision d’annulation (R13, R14) | `3af2224` | Les quatre paliers ont été comparés à l’énoncé pour les deux saisons. | Seule la nuit d’arrivée détermine le barème. |
| 9 | 18/12 13h52 | 3 | Calcul des montants d’annulation (R13, R14) | `0971faf` | 24 tests PHP réussis : 7 exemples du sujet, 16 cas aux seuils et un arrondi à 0,5 Ar. | À 13 jours, une arrivée le 14 juillet donne 30 %, et une arrivée le 15 juillet donne 70 %. |
| 10 | 18/12 15h12 | 2 | Intégration et vérification du devis complet du binôme | `0dc5a80` | 16 tests HTTP réussis : 9 devis de l’énoncé, 2 seuils d’acompte et 5 cas de validation et de séjour minimal. | Contributions A et B réunies sur `dev`, avec restauration des journaux déjà publiés. |
| 11 | 18/12 15h16 | 3 | Enregistrement et affichage de l’annulation (R13, R14) | `86644b8` | 15 scénarios HTTP et SQLite : montants du sujet, refus, statut et date enregistrés, créneau de nouveau libre. | Une seconde annulation ne modifie pas les montants ni la date enregistrés. |
| 12 | 18/12 16h14 | 3 | Validation finale, captures et nettoyage de la preuve de concurrence sous Windows | `7b06a3f` | Les deux scénarios de concurrence donnent 2 puis 1 réservation. Parcours devis, réservation, doublon, annulation et reprise vérifié dans une base isolée. | Quatre captures réelles de l’interface dans le dossier captures. |
| 13 | 18/12 16h15 | 2 | Priorité du refus de date invalide | `e65190c` | Deux essais sur un identifiant inexistant, avec une date impossible puis avec des dates valides. | La date invalide produit un seul refus, même si le bungalow manque. |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `0dd4719` | Relecture technique du contrôle de disponibilité. Les bornes strictes, les fermetures et le statut confirmé correspondent à R2. | `1c68a2c` et 24 essais HTTP |
| 2 | `58ef578` | Le devis applique la remise la plus forte et garde la taxe hors remise. Le séjour minimal et le prix des nuits ont été raccordés au résultat. | `0dc5a80` et 16 essais HTTP |
| 3 | `7533295`, `37c3ff4` | Relecture du recalcul sous verrou et de la preuve à deux connexions. Un correctif libère le curseur SQLite avant de nettoyer la base de test sous Windows. | `7b06a3f` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `1c68a2c` |
| 2 | `niveau-2` | `0dc5a80` |
| 3 | `niveau-3` | `259bcc5` |
