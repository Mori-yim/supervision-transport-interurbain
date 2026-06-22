<?php
/**
 * ============================================================================
 * Fichier : controllers/SiteControleur.php
 * Role    : Gestion des sites logistiques (carrieres, depots, stations).
 *           Reserve a l'administrateur : c'est lui qui structure le reseau.
 * ============================================================================
 */

require_once __DIR__ . '/../models/Site.php';
require_once __DIR__ . '/../models/Camion.php';

verifierConnexionActive();
verifierRoleAutorise(['admin']);

$pdo = getConnexionBDD();
$modeleSite = new Site($pdo);
$modeleCamion = new Camion($pdo);

// ============================================================================
// CAS 1 : Ajout d'un nouveau site
// ============================================================================
if ($action === 'site_ajouter') {
    $messageErreur = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifierJetonCSRF($_POST['jeton_csrf'] ?? '')) {
            $messageErreur = 'Session expiree, veuillez reessayer.';
        } else {
            $donneesSite = [
                'nom_site' => nettoyerChaine($_POST['nom_site'] ?? ''),
                'ville' => nettoyerChaine($_POST['ville'] ?? ''),
                'adresse' => nettoyerChaine($_POST['adresse'] ?? ''),
                'latitude' => (float) ($_POST['latitude'] ?? 0),
                'longitude' => (float) ($_POST['longitude'] ?? 0),
                'type_site' => $_POST['type_site'] ?? 'autre',
                'capacite_max_camions' => (int) ($_POST['capacite_max_camions'] ?? 50),
            ];

            if (empty($donneesSite['nom_site']) || empty($donneesSite['ville']) || empty($donneesSite['latitude'])) {
                $messageErreur = 'Veuillez remplir tous les champs obligatoires, y compris les coordonnees GPS.';
            } else {
                if ($modeleSite->creer($donneesSite)) {
                    enregistrerActivite($pdo, $_SESSION['id_utilisateur'], 'Ajout site', $donneesSite['nom_site']);
                    header('Location: ' . URL_BASE . '/index.php?page=sites&ajout=succes');
                    exit;
                } else {
                    $messageErreur = 'Une erreur est survenue lors de la creation du site.';
                }
            }
        }
    }

    $titrePage = 'Ajouter un site';
    require __DIR__ . '/../views/sites/ajouter.php';
    exit;
}

// ============================================================================
// CAS 2 (par defaut) : Liste de tous les sites
// ============================================================================
$listeSites = $modeleSite->listerTous();
// Pour chaque site, on calcule le nombre de camions actuellement rattaches
foreach ($listeSites as &$site) {
    $site['nombre_camions'] = $modeleSite->compterCamionsParSite($site['id_site']);
}
unset($site); // bonne pratique : on detruit la reference apres une boucle foreach par reference

$titrePage = 'Sites logistiques';
require __DIR__ . '/../views/sites/liste.php';
