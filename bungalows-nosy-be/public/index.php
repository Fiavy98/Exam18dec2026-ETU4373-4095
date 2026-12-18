<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Annulation;
use Bungalows\Base;
use Bungalows\Disponibilite;
use Bungalows\TarificationNuits;
use Bungalows\ValidationDemande;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());
Flight::route('POST /devis', function (): void {
    $saisie = demande();
    $jour = jourDuFormulaire();
    $arrivee = $saisie['arrivee'];
    $depart = $saisie['depart'];

    $erreurs = ValidationDemande::validerDates($arrivee, $depart, $jour);
    $lignes = [];
    $detail = [];

    if ($erreurs === []) {
        $db = Base::ouvrir();
        $requete = $db->prepare('SELECT capacite, prix_base FROM bungalow WHERE id = :id');
        $requete->execute(['id' => $saisie['id_bungalow']]);
        $bungalow = $requete->fetch();

        if ($bungalow === false) {
            $erreurs[] = 'Bungalow inconnu.';
        } else {
            $erreurs = ValidationDemande::valider(
                $arrivee,
                $depart,
                $jour,
                $saisie['adultes'],
                $saisie['enfants'],
                (int) $bungalow['capacite']
            );

            if ($erreurs === []) {
                $tarif = TarificationNuits::calculerNuits(
                    (int) $bungalow['prix_base'],
                    $arrivee,
                    $depart
                );

                if ($tarif['nuits'] < $tarif['minimum']) {
                    $erreurs[] = 'Séjour de ' . $tarif['minimum'] . ' nuits minimum.';
                }

                if (!Disponibilite::estDisponible(
                    $db,
                    $saisie['id_bungalow'],
                    $arrivee,
                    $depart
                )) {
                    $erreurs[] = 'Le bungalow est indisponible pour ces dates.';
                }

                if ($erreurs === []) {
                    $lignes = [
                        ['Nombre de nuits', $tarif['nuits'] . ' nuits'],
                        ['Sous-total des nuits', $tarif['sous_total']],
                    ];
                    $detail = $tarif['detail'];
                }
            }
        }
    }

    page([
        'saisie' => $saisie,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => $lignes,
            'detail' => $detail,
            'reservable' => false,
        ],
        'message' => $erreurs === []
            ? ['type' => 'ok', 'texte' => 'Demande acceptable.']
            : null,
    ]);
});

Flight::route('POST /annuler/@id', function (string $id): void {
    $jour = jourDuFormulaire();
    $numero = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($numero === false) {
        page(['message' => ['type' => 'erreur', 'texte' => 'Réservation inconnue.']]);
        return;
    }

    $resultat = Annulation::enregistrer(Base::ouvrir(), $numero, $jour);
    if (!$resultat['succes']) {
        page(['message' => ['type' => 'erreur', 'texte' => implode(' ', $resultat['erreurs'])]]);
        return;
    }

    $montants = $resultat['montants'];
    $formater = static fn (int $montant): string => number_format($montant, 0, ',', ' ') . ' Ar';
    $texte = sprintf(
        'Réservation annulée. Pénalité de %s. Remboursement de %s. Reste dû de %s.',
        $formater($montants['penalite']),
        $formater($montants['remboursement']),
        $formater($montants['reste_du'])
    );
    page(['message' => ['type' => 'ok', 'texte' => $texte]]);
});

Flight::start();
