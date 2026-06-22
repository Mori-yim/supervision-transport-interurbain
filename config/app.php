<?php
/**
 * ============================================================================
 * Fichier : config/app.php
 * Role    : Configuration generale de l'application TADPELE CAM
 *           (demarrage de session securisee, constantes globales, fuseau horaire)
 * ============================================================================
 */

// On force l'affichage de l'heure locale du Cameroun (Afrique/Douala = UTC+1)
// pour que toutes les dates de mouvements et de positions GPS soient justes
date_default_timezone_set('Africa/Douala');

/**
 * Configuration des parametres de session AVANT de la demarrer.
 * Ces parametres renforcent la securite des cookies de session :
 * - httponly : le cookie de session n'est pas accessible en JavaScript
 *              (protection contre le vol de session via faille XSS)
 * - samesite : empeche le cookie d'etre envoye depuis un autre site
 *              (protection contre les attaques CSRF)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,            // Le cookie expire a la fermeture du navigateur
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

// Nom de l'application, utilise dans les titres de pages et les emails
define('NOM_APPLICATION', 'TADPELE CAM');

// Chemin de base de l'application (utile pour generer les liens et les
// chemins vers les fichiers CSS/JS/images depuis n'importe quelle vue).
//
// IMPORTANT : ce chemin est calcule DYNAMIQUEMENT a partir de l'URL reelle
// de la requete, plutot que d'etre code en dur (par exemple '/tadpele').
// Cela rend l'application portable quel que soit :
//   - le nom du dossier d'installation (tadpele, TADPELE_CAM, projet-bgfi...)
//   - le port utilise par le serveur local (80, 8080, 8083...)
//   - le sous-dossier eventuel sur un hebergement mutualise
//
// Selon la configuration du serveur (mod_php classique ou mod_fcgid/PHP-FPM
// comme c'est le cas avec certaines installations WampServer recentes),
// $_SERVER['SCRIPT_NAME'] peut se comporter differemment. On utilise donc
// PHP_SELF en priorite (plus fiable avec mod_fcgid), avec un repli sur
// SCRIPT_NAME si PHP_SELF est absent.
$cheminScriptActuel = $_SERVER['PHP_SELF'] ?? $_SERVER['SCRIPT_NAME'] ?? '';
$dossierBaseCalcule = str_replace('\\', '/', dirname($cheminScriptActuel));

// Si l'application est installee a la racine du serveur, dirname() renvoie
// "/" : on le remplace par une chaine vide pour eviter un double slash
// dans les URLs generees (ex : "//public/css/style.css").
if ($dossierBaseCalcule === '/' || $dossierBaseCalcule === '\\') {
    $dossierBaseCalcule = '';
}
define('URL_BASE', $dossierBaseCalcule);

// --- Aide au diagnostic (desactivee par defaut) ---
// En cas de probleme de chemin (CSS non charge, page "Not Found" apres une
// redirection), on peut ajouter ?debug_chemin=1 a l'URL pour afficher les
// valeurs calculees et identifier precisement la cause.
if (isset($_GET['debug_chemin'])) {
    echo '<pre style="background:#16263B;color:#F5F3EE;padding:20px;font-family:monospace;">';
    echo "SCRIPT_NAME    : " . ($_SERVER['SCRIPT_NAME'] ?? '(non defini)') . "\n";
    echo "PHP_SELF       : " . ($_SERVER['PHP_SELF'] ?? '(non defini)') . "\n";
    echo "REQUEST_URI    : " . ($_SERVER['REQUEST_URI'] ?? '(non defini)') . "\n";
    echo "SERVER_PORT    : " . ($_SERVER['SERVER_PORT'] ?? '(non defini)') . "\n";
    echo "HTTP_HOST      : " . ($_SERVER['HTTP_HOST'] ?? '(non defini)') . "\n";
    echo "URL_BASE calcule : " . $dossierBaseCalcule . "\n";
    echo "</pre>";
}

// Duree maximale d'inactivite avant deconnexion automatique (en secondes)
// 30 minutes : un bon compromis entre confort et securite bancaire
define('DUREE_MAX_INACTIVITE', 1800);

// On inclut la connexion a la base de donnees, disponible partout ensuite
require_once __DIR__ . '/database.php';
