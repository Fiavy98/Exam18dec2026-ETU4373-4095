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
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 12h01 | Codex (GPT-6) | Implémenter et vérifier le comptage des conflits de réservation et de fermeture pour R2 | Gardée puis adaptée au schéma et aux tests du projet | Création de `Disponibilite::compterConflits()` avec intervalles stricts, paramètre optionnel d’ID ignoré et filtre `CONFIRMEE` | `php -l` réussi ; tests SQLite en mémoire sur occupation, départ/réouverture, fermeture, réservation annulée et ID ignoré | `0dd4719` |
| 2 | 12h51 | Codex (GPT-6) | Ajouter taxe, total et acompte R11/R12 aux calculs du devis | Gardée et adaptée aux règles du TP | Ajout des calculs de taxe plafonnée à 7 nuits, total et acompte avec seuil de 7 jours | `php -l` réussi ; tests SQLite en mémoire des montants, seuils, plafond et arrondi | `112fa55` |
| 3 | 13h05 | Codex (GPT-6) | Assembler le devis complet avec les règles tarifaires R5 à R7 et les calculs de B | Adaptée au contrat décrit dans le guide de A, absent de sa branche `eddy` | Ajout de `TarificationNuits` et intégration des contrôles de disponibilité/minimum et de tous les montants dans `POST /devis` | Neuf scénarios de devis conformes ; essais HTTP 200 et refus R7 cumulés vérifiés | |
| 3 | | | | | | | |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
