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
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | |18/12 11h15|0 |Initialisation du journal|`1061ba2`| | |
| 2 | 18/12 11h25 |0|Initialisation du note |`3632893`| | |
| 3 | 18/12 12h01 | 1 | Disponibilité (R2) | `0dd4719` | Ylang 13–15 janvier : occupé ; 16–18 : libre ; fermeture Vanille refusée, réouverture libre ; ID 3 ignoré et réservation annulée non comptés | Comptage des deux types de conflits dans un SELECT paramétré |
| 4 | 18/12 12h29 | 1 | Disponibilité dans le devis et essais croisés | `7f4c2d1` | Ylang 13–15 janvier : refusé (occupé) ; Vanille 8–10 mars : accepté à la réouverture ; Ylang occupé avec 0 adulte : refusé pour validation, sans contrôle de disponibilité | Réponses HTTP 200 pour les trois cas ; validation exécutée avant le contrôle R2|
| 5 | 18/12 12h36 | 2 | Remises et fidélité (R8 à R10) | `4f024de` | Seuils 6/7 et 13/14 nuits ; Faly à 7 nuits : durée 10 % ; Faly à 5 nuits en basse saison : fidélité 8 % ; haute saison : fidélité exclue ; courriel avec casse/espaces ; départ au jour simulé inclus ; séjours futur et annulé exclus ; 5 % de 10 Ar = 1 Ar | Tests SQLite en mémoire réussis|
| 6 | 18/12 12h51 | 2 | Taxe et acompte (R11, R12) | `112fa55` | 14 nuits, 2 adultes : taxe 28 000 Ar ; acompte à 6/7 jours, plaf ond et arrondi vérifiés | Tests SQLite en mémoire réussis |
| 7 | 18/12 13h05 | 2 | Devis complet et séjour minimal (R5 à R12) |`58ef578` | Vanille 4–7 fév. : 612 000 Ar ; Faly 8–13 fév. : remise 8 %, total 891 120 Ar ; minimum juillet/Noel refusé ; refus disponibilité + minimum affichés | Neuf devis de référence conformes ; route HTTP 200 |
| 8 | 18/12 13h24 | 3 | Réservation sous transaction (R15) | | Vanille 4–7 fév. : net 612 000, taxe 12 000, acompte 184 000 ; doublon et séjour trop court refusés ; rollback et reprise après erreur/verrou vérifiés | `BEGIN IMMEDIATE` avant recalcul et insertion ; courriel normalisé |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
