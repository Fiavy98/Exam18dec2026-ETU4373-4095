# Journal d'usage de l'IA individuel

**Nom et prénom :** RAMAROHAJAINA Eddy Ammi Prospere
**Numéro étudiant :** ETU4095
**Binôme avec :** ANDRIAMITSINJO Maintso Fiavy Miroso (ETU4373)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 11h17 | ChatGPT / GPT Luna | Analyser le projet et préparer les tâches, essais et étapes Git | Gardée pour le planning local | Préparation mise à jour selon les journaux déjà créés dans le dépôt | Comparaison avec le sujet et l'historique Git | `20a7640` (première tâche planifiée) |
| 2 | 11h42 | ChatGPT / GPT Luna | Vérifier la tâche 0 et préparer mes journaux sans commit | Gardée pour la préparation | Lignes d'exemple retirées et lignes de préparation ajoutées | Chemins du dossier `journal/` et auteurs des commits contrôlés. Accueil testé en HTTP 200. | `650bbce` |
| 3 | 11h58 | ChatGPT / GPT Luna | Aide au code et aux essais de R1 | Gardée | Création de `ValidationDemande.php` avec réutilisation de `Dates::lire()` | Date inexistante, format incomplet, arrivée passée, départ égal à l’arrivée et arrivée le jour même | `20a7640` |
| 4 | 12h11 | ChatGPT / GPT Luna | Aide au code et aux tests de R3/R4 | Gardée | Ajout de `valider()` à la classe existante | Capacité de Vanille, 30 et 31 nuits, cumul des refus et priorité de la date invalide | `9582370` |
| 5 | 12h25 | ChatGPT / GPT Luna | Aide à l’intégration de la route `POST /devis` | Gardée | Branchement des classes de validation et de disponibilité dans `public/index.php` | 23 cas HTTP vérifiés, dont les frontières des réservations et de la fermeture | `fb7e2ee` |
| 6 | 12h46 | ChatGPT / GPT Luna | Aide au code et aux essais des saisons (R5) | Gardée | Ajout de `coefficientSaison()` dans `src/TarificationNuits.php` | Vérification automatisée des 731 dates de 2027 et 2028 | `59f3f21` |
| 7 | 12h59 | ChatGPT | Aide au calcul du prix des nuits et de la majoration du week-end (R6) | Gardée | Ajout de `calculerNuits()`, du détail par nuit, du sous-total et de l’indicateur de haute saison | Six scénarios vérifiés, dont vendredi et samedi, le dimanche, un séjour à cheval sur deux années et l’arrondi à l’ariary | `2596b7b` |
| 8 | 13h10 (tâche R7) | ChatGPT | Aide au calcul du séjour minimal et à l’affichage des refus dans le devis (R7) | Reprise avec correction | Ajout du minimum par nuit, affichage du détail et cumul des refus de durée minimale et d’indisponibilité. Initialisation à 1 nuit ajoutée après vérification. | 10 essais HTTP réussis après correction, dont le départ le 24 décembre et un séjour à la fois trop court et indisponible. | `ebe2fe9` |
| 9 | 13h52 | ChatGPT / Codex | Écrire et vérifier le calcul des montants d’annulation (R13, R14) | Gardée | Ajout de `Annulation::calculer()` avec les dates et le coefficient de saison du projet. | 24 tests PHP réussis sur les paliers, les montants et l’arrondi. | `0971faf` |
| 10 | 15h12 | ChatGPT / Codex | Intégrer et tester le niveau 2 du binôme, rétablir les journaux et poser le tag | Gardée | Raccord du calcul des nuits au devis complet et restauration des versions précédemment publiées des journaux. | 16 requêtes HTTP réussies sur le commit d’intégration en base isolée. | `0dc5a80` |
| 11 | 15h16 | ChatGPT / Codex | Brancher et vérifier la route d’annulation (R13, R14) | Gardée | Ajout de `POST /annuler/@id`, enregistrement logique sous SQLite et affichage des montants. | 15 scénarios HTTP et SQLite sur une base isolée, dont un second appel refusé et le bungalow de nouveau libre. | `86644b8` |
| 12 | 16h14 | ChatGPT / Codex | Vérifier le rendu, produire les captures et rejouer la preuve de concurrence | Gardée | Tests d’interface sur une base isolée et fermeture du curseur de la preuve avant suppression du fichier SQLite temporaire. | Neuf devis de l’énoncé, six refus, parcours complet et deux scénarios de concurrence. | `7b06a3f` |
| 13 | 16h15 | ChatGPT / Codex | Vérifier la priorité du message de date invalide | Gardée | Le devis valide l’arrivée, le départ et le jour simulé avant de signaler un bungalow inconnu. | Date impossible puis date valide pour un identifiant inexistant. | `e65190c` |

## Bilan personnel (trois à cinq lignes)

La vérification du devis a révélé une variable de séjour minimal sans valeur en basse saison. Le test de février a permis de repérer le défaut et de valider la correction à une nuit.
Les essais du week-end montrent l’intérêt de calculer et d’arrondir le prix de chaque nuit avant de sommer les montants.
Pour R14, je peux expliquer pourquoi seule la nuit d’arrivée fixe le barème et pourquoi on double les seuils en jours en haute saison.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
