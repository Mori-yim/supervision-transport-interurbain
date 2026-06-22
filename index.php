<?php
/**
 * ============================================================================
 * Fichier : index.php
 * Role    : Point d'entree UNIQUE de toute l'application TADPELE CAM.
 *
 * Principe du "Front Controller" : au lieu d'avoir un fichier .php par page
 * (ce qui complique la securite et la maintenance), TOUTES les requetes
 * passent par ce fichier, qui decide ensuite quel controleur appeler selon
 * le parametre "page" recu dans l'URL.
 *
 * Exemple d'URL : index.php?page=tableau_bord
 * ============================================================================
 */

// --- MODE DIAGNOSTIC TEMPORAIRE ---
// Une page blanche en PHP signifie generalement une erreur fatale dont
// l'affichage est desactive par defaut (php.ini : display_errors = Off,
// configuration courante sur de nombreuses installations WampServer).
// Ces deux lignes forcent l'affichage de toute erreur a l'ecran, ce qui
// transforme une page blanche en un message d'erreur exploitable.
// A RETIRER avant une mise en production reelle (ne jamais exposer le
// detail des erreurs PHP a des utilisateurs finaux).
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Chargement de la configuration generale (session, BDD, fuseau horaire)
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/securite.php';

// On recupere la page demandee dans l'URL. Si aucune page n'est precisee,
// on affiche par defaut la page de connexion.
$pageDemandee = $_GET['page'] ?? 'connexion';

/**
 * Tableau de routage : associe chaque "page" a son fichier de controleur.
 * Cette approche centralisee permet de voir d'un coup d'oeil toutes les
 * routes disponibles dans l'application, et facilite l'ajout de nouvelles
 * fonctionnalites sans toucher au reste du code.
 */
$tableDeRoutage = [
    // --- Authentification (accessible sans etre connecte) ---
    'connexion' => 'controllers/AuthControleur.php',
    'deconnexion' => 'controllers/AuthControleur.php',

    // --- Tableau de bord (commun aux 3 roles, contenu adapte selon le role) ---
    'tableau_bord' => 'controllers/TableauBordControleur.php',

    // --- Gestion de la flotte de camions ---
    'camions' => 'controllers/CamionControleur.php',
    'camion_detail' => 'controllers/CamionControleur.php',
    'camion_ajouter' => 'controllers/CamionControleur.php',

    // --- Gestion des chauffeurs ---
    'chauffeurs' => 'controllers/ChauffeurControleur.php',
    'chauffeur_detail' => 'controllers/ChauffeurControleur.php',
    'chauffeur_ajouter' => 'controllers/ChauffeurControleur.php',

    // --- Mouvements (entrees/sorties + bascule) ---
    'mouvements' => 'controllers/MouvementControleur.php',
    'mouvement_enregistrer' => 'controllers/MouvementControleur.php',

    // --- Carte de geolocalisation temps reel ---
    'carte_suivi' => 'controllers/CarteControleur.php',

    // --- Videosurveillance ---
    'cameras' => 'controllers/CameraControleur.php',

    // --- Gestion des sites (admin) ---
    'sites' => 'controllers/SiteControleur.php',
    'site_ajouter' => 'controllers/SiteControleur.php',

    // --- Gestion des utilisateurs (admin) ---
    'utilisateurs' => 'controllers/UtilisateurControleur.php',
    'utilisateur_ajouter' => 'controllers/UtilisateurControleur.php',

    // --- Rapports et statistiques (partenaires + admin) ---
    'rapports' => 'controllers/RapportControleur.php',

    // --- API interne (utilisee par le JavaScript en AJAX, ex : carte temps reel) ---
    'api_positions' => 'controllers/ApiControleur.php',
    'api_alertes' => 'controllers/ApiControleur.php',
];

// On verifie que la page demandee existe bien dans notre table de routage
if (array_key_exists($pageDemandee, $tableDeRoutage)) {
    $cheminControleur = __DIR__ . '/' . $tableDeRoutage[$pageDemandee];

    if (file_exists($cheminControleur)) {
        // On rend la page demandee accessible au controleur via une variable
        $action = $pageDemandee;
        require $cheminControleur;
    } else {
        http_response_code(500);
        echo 'Erreur serveur : controleur introuvable.';
    }
} else {
    // Route inconnue : page 404 personnalisee
    http_response_code(404);
    require __DIR__ . '/views/404.php';
}
