# Journal d'usage de l'IA individuel

**Nom et prénom :** ANDRIAMITSINJO Maintso Fiavy Miroso
**Numéro étudiant :** ETU4373
**Binôme avec :** RAMAROHAJAINA Eddy Ammi Prospere (ETU004095)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications et interventions personnelles | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | 11h10 | ChatGPT – GPT-6 | Comprendre la condition de chevauchement entre deux périodes. | Proposition adaptée après analyse des cas limites. | Analyse de la condition proposée et remplacement de `<=` par `<` après vérification du tableau de l'énoncé. | Tableau de l'énoncé : 4 cas sur 4. | `a1b2c3d` |
| 1 | 12h01 | ChatGPT – GPT-6 | Comprendre et mettre en place le comptage des conflits de réservation et de fermeture pour R2. | Conseils et logique de calcul retenus, puis adaptés au schéma existant. | Implémentation de `Disponibilite::compterConflits()` en respectant la structure du projet, avec intervalles stricts, exclusion d'un ID et filtre `CONFIRMEE`. | `php -l` réussi ; tests SQLite en mémoire sur occupation, départ/réouverture, fermeture, réservation annulée et ID ignoré. | `0dd4719` |
| 2 | 12h51 | ChatGPT – GPT-6 | Comprendre les règles de calcul de la taxe, du total et de l'acompte R11/R12. | Explications et propositions de calcul adaptées aux règles du TP. | Intégration des calculs de taxe plafonnée à 7 nuits, du total et de l'acompte avec le seuil de 7 jours. | `php -l` réussi ; tests SQLite en mémoire des montants, seuils, plafond et arrondi. | `112fa55` |
| 3 | 13h05 | ChatGPT – GPT-6 | Obtenir des conseils pour assembler le devis en respectant les règles tarifaires R5 à R7 et les calculs de B. | Suggestions adaptées au contrat décrit dans le guide de A, absent de la branche `eddy`. | Conception et intégration de `TarificationNuits`, puis adaptation de la route `POST /devis` aux contrôles de disponibilité, de minimum et aux différents calculs. | Neuf scénarios de devis conformes ; essais HTTP 200 et refus R7 cumulés vérifiés. | |
| 4 | 13h24 | ChatGPT – GPT-6 | Comprendre comment sécuriser l'enregistrement transactionnel R15 et éviter les incohérences lors du recalcul du devis. | Explication de la démarche transactionnelle et des contrôles nécessaires. | Mise en œuvre de `Reservation::enregistrer()` avec `BEGIN IMMEDIATE`, revalidation, calcul commun, rollback, insertion paramétrée et gestion du verrou occupé. | Tests SQLite : succès et montants, doublon/refus, rollback après exception, reprise et deux connexions sous verrou. | |
| 5 | 14h29 | ChatGPT – GPT-6 | Identifier les risques liés aux dates invalides ou à un séjour inversé dans `TarificationNuits`. | Proposition de validation défensive retenue après analyse. | Ajout d'une exception explicite lorsque les dates sont invalides ou lorsque le départ n'est pas après l'arrivée. | Test ciblé non exécuté. | `375ebec` |
| 6 | 14h35 | ChatGPT – GPT-6 | Vérifier la nécessité de valider les dates avant le calcul de l'acompte R12. | Conseil retenu et adapté au code existant. | Ajout d'une vérification des dates avant l'appel à `Dates::ecartJours()`. | `php -l` réussi ; seuils 6/7 jours inchangés et dates invalides refusées proprement. | |
| 7 | 14h55 | ChatGPT – GPT-6 | Analyser le comptage des séjours de fidélité (R9) et rechercher une éventuelle anomalie. | Piste de correction validée après reproduction du problème. | Identification du cas du courriel vide et correction pour retourner 0 séjour terminé lorsque le courriel normalisé est vide. | SQLite : vide ignoré, départ au jour inclus, futur/annulé exclus, casse et espaces ignorés. | |
| 8 | 15h16 | ChatGPT – GPT-6 | Comprendre les étapes nécessaires à l'ajout de la route `POST /reserver` pour la tâche 3.2. | Accompagnement sur l'utilisation du service transactionnel existant. | Création et intégration de la route : lecture de la demande et du jour simulé, appel à `Reservation::enregistrer()` et affichage d'une confirmation ou d'un refus. | `php -l` réussi ; essai HTTP Vanille accepté puis doublon refusé ; réservation de test supprimée. | |
| 9 | 15h21 | ChatGPT – GPT-6 | Déterminer dans quelles conditions l'action de réservation doit être accessible après un devis. | Explication de la condition de validation retenue. | Adaptation de `reservable` pour qu'il soit vrai uniquement lorsque le calcul complet ne retourne aucune erreur. | Essais HTTP : bouton présent pour le devis valide et absent si la capacité est dépassée ; `php -l` réussi. | |
| 10 | 15h40 | ChatGPT – GPT-6 | Vérifier la tâche 3.2 après l'intégration de l'annulation de A. | Analyse et vérification du fonctionnement ; aucune correction supplémentaire nécessaire. | Exécution de tests sur le code fusionné, notamment l'envoi de montants falsifiés et les parcours de réservation, doublon, annulation et reprise. | Montants recalculés par le serveur ; doublon refusé ; annulation exclue du compteur de fidélité ; même créneau ensuite accepté ; données de test supprimées. | `0151bfe` |
| 11 | 15h57 | ChatGPT – GPT-6 | Comprendre et illustrer le risque de concurrence lors de deux réservations simultanées sans verrouillage. | Explication du scénario et proposition d'une démarche de démonstration adaptée au script existant. | Adaptation de `concurrence.php` pour simuler deux connexions qui vérifient simultanément la disponibilité du même créneau avant d'insérer chacune une réservation confirmée. | `php -l` réussi ; deux exécutions constatent chacune 2 réservations en conflit. | `c2b7a60` |

## Bilan personnel (trois à cinq lignes)

J’ai utilisé ChatGPT comme aide à la programmation, via l’assistant Codex (GPT-6). Les réponses ont parfois proposé des extraits de code, ensuite intégrés et testés dans le projet ; elles ne constituaient pas une application complète prête à rendre. Je reste responsable de comprendre et de pouvoir expliquer le code livré.

1. **Un cas où l'IA s'est trompée, et comment vous l'avez repéré :** Certaines propositions ne correspondaient pas directement à la structure ou aux règles de mon projet. Je les ai confrontées au schéma existant et aux exigences du TP avant de les adapter.

2. **Une chose comprise grâce à elle :** J'ai mieux compris la gestion des intervalles de réservation, les transactions SQLite et l'importance de recalculer les montants côté serveur pour éviter les données falsifiées.

3. **Une règle (R1 à R15) que je sais maintenant expliquer sans elle :** R15 : une réservation doit être enregistrée dans une transaction afin de garantir la cohérence des données. La disponibilité et les montants doivent être vérifiés à nouveau avant l'insertion. En cas d'échec, la transaction doit être annulée.
   
## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
