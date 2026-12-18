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

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 12h01 | ChatGPT | Aide à implémenter et vérifier le comptage des conflits de réservation et de fermeture pour R2 | Gardée puis adaptée au schéma et aux tests du projet | Création de `Disponibilite::compterConflits()` avec intervalles stricts, paramètre optionnel d’ID ignoré et filtre `CONFIRMEE` | `php -l` réussi ; tests SQLite en mémoire sur occupation, départ/réouverture, fermeture, réservation annulée et ID ignoré | `0dd4719` |
| 2 | 12h51 | ChatGPT | Aide au calcul de la taxe, du total et de l’acompte R11/R12 | Gardée et adaptée aux règles du TP | Ajout des calculs de taxe plafonnée à 7 nuits, total et acompte avec seuil de 7 jours | `php -l` réussi ; tests SQLite en mémoire des montants, seuils, plafond et arrondi | `112fa55` |
| 3 | 13h05 | ChatGPT | Aide à assembler le devis complet avec les règles tarifaires R5 à R7 et les calculs de B | Adaptée au contrat décrit dans le guide de A, absent de sa branche `eddy` | Ajout de `TarificationNuits` et intégration des contrôles de disponibilité/minimum et de tous les montants dans `POST /devis` | Neuf scénarios de devis conformes ; essais HTTP 200 et refus R7 cumulés vérifiés | `58ef578` |
| 4 | 13h24 | ChatGPT | Aide à créer l’enregistrement transactionnel R15 avec recalcul fiable du devis | Gardée et adaptée au flux existant | Ajout de `Reservation::enregistrer()` avec `BEGIN IMMEDIATE`, revalidation et calcul commun, rollback métier/exception, insertion paramétrée et gestion du verrou occupé | Tests SQLite : succès et montants, doublon/refus, rollback après exception, reprise et deux connexions sous verrou | `d644745` |
| 5 | 14h29 | ChatGPT | Renforcer `TarificationNuits` contre les dates invalides ou un séjour inversé | Proposition adaptée à une garde de validation avant le calcul | Ajout d’une exception explicite si les dates sont invalides ou si le départ n’est pas après l’arrivée | Test ciblé non exécuté | `375ebec` |
| 6 | 14h35 | ChatGPT | Ajouter une validation défensive des dates dans le calcul de l’acompte R12 | Garde proposée dans le code de B | Vérification des dates avant d’appeler `Dates::ecartJours()` | `php -l` réussi ; seuils 6/7 jours inchangés et dates invalides refusées proprement | |
| 7 | 14h55 | ChatGPT | Vérifier puis corriger le comptage de fidélité (R9) | Bug reproduit puis corrigé | Retourner 0 séjour terminé si le courriel normalisé est vide | SQLite : vide ignoré, départ au jour inclus, futur/annulé exclus, casse/espaces ignorés | |
| 8 | 15h16 | ChatGPT | Ajouter un premier petit pas de la route `POST /reserver` pour la tâche 3.2 | Adaptée au service transactionnel existant | La route lit la demande et le jour simulé, appelle `Reservation::enregistrer()` et affiche une confirmation ou un refus | `php -l` réussi ; essai HTTP Vanille accepté puis doublon refusé ; réservation de test supprimée | |
| 9 | 15h21 | ChatGPT | Afficher l’action de réservation uniquement après un devis valide | Adaptée à la structure de résultat existante | `reservable` devient vrai seulement si le calcul complet ne retourne aucune erreur | Essais HTTP : bouton présent pour le devis valide et absent si la capacité est dépassée ; `php -l` réussi | |

## Bilan personnel (trois à cinq lignes)

J’ai utilisé ChatGPT comme aide à la programmation. Les réponses ont parfois proposé des pistes ou des extraits de code, que j’ai adaptés et vérifiés dans le projet ; elles ne constituaient pas une application complète prête à rendre. Je reste responsable de comprendre et de pouvoir expliquer le code livré.

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
