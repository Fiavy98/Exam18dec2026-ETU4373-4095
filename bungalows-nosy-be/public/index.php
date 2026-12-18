<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Devis;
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
    $db = Base::ouvrir();
    $saisie = demande();
    $jour = jourDuFormulaire();
    $erreurs = [];

    $requete = $db->prepare('SELECT capacite FROM bungalow WHERE id = :id');
    $requete->execute(['id' => $saisie['id_bungalow']]);
    $bungalow = $requete->fetch();

    if ($bungalow === false) {
        $erreurs[] = 'Le bungalow demandé n’existe pas.';
    } else {
        $erreurs = ValidationDemande::valider(
            $saisie['arrivee'],
            $saisie['depart'],
            $jour,
            $saisie['adultes'],
            $saisie['enfants'],
            (int) $bungalow['capacite']
        );

        // Les deux contrôles sont évalués après validation pour afficher tous leurs refus.
        if ($erreurs === []) {
            if (!Disponibilite::estDisponible(
                $db,
                $saisie['id_bungalow'],
                $saisie['arrivee'],
                $saisie['depart']
            )) {
                $erreurs[] = 'Ce bungalow n’est pas disponible pour ces dates.';
            }

            $prixBase = $db->prepare('SELECT prix_base FROM bungalow WHERE id = :id');
            $prixBase->execute(['id' => $saisie['id_bungalow']]);
            $tarification = TarificationNuits::calculer(
                (int) $prixBase->fetchColumn(),
                $saisie['arrivee'],
                $saisie['depart']
            );

            if ($tarification['nuits'] < $tarification['minimum']) {
                $erreurs[] = 'Le séjour doit durer au moins ' . $tarification['minimum'] . ' nuits pour ces dates.';
            }
        }
    }

    $lignes = [];
    $detail = [];
    if ($erreurs === [] && isset($tarification)) {
        $remise = Devis::calculerRemise(
            $db,
            $saisie['email'],
            $jour,
            $tarification['nuits'],
            $tarification['sous_total'],
            $tarification['haute_saison']
        );
        $totaux = Devis::calculerTotaux(
            $saisie['adultes'],
            $tarification['nuits'],
            $remise['net'],
            $saisie['arrivee'],
            $jour
        );

        $lignes = [
            ['Nombre de nuits', $tarification['nuits'] . ' nuits'],
            ['Sous-total', $tarification['sous_total']],
            ['Remise ' . $remise['type'] . ' (' . $remise['pourcentage'] . ' %)', $remise['montant']],
            ['Net', $remise['net']],
            ['Taxe de séjour (sur place)', $totaux['taxe']],
            ['Total', $totaux['total']],
            ['Acompte', $totaux['acompte']],
        ];
        $detail = $tarification['detail'];
    }

    $resultat = [
        'erreurs' => $erreurs,
        'lignes' => $lignes,
        'detail' => $detail,
        'reservable' => false,
    ];

    page(['saisie' => $saisie, 'jour' => $jour, 'resultat' => $resultat]);
});

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::start();
