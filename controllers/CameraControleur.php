<?php
/**
 * ============================================================================
 * Fichier : controllers/CameraControleur.php
 * Role    : Affiche la grille des cameras de surveillance par site, avec
 *           leur statut (en ligne / hors ligne / maintenance).
 *
 * NOTE IMPORTANTE : dans cette version de demonstration, aucun flux video
 * reel n'est diffuse. Chaque camera est representee par un apercu visuel
 * stylise. En production, il faudrait integrer un vrai flux (RTSP/HLS)
 * via un lecteur video adapte, ce qui sort du cadre de ce test technique.
 * ============================================================================
 */

require_once __DIR__ . '/../models/Camera.php';
require_once __DIR__ . '/../models/Site.php';

verifierConnexionActive();

$pdo = getConnexionBDD();
$modeleCamera = new Camera($pdo);
$modeleSite = new Site($pdo);

$roleConnecte = $_SESSION['role'];

// Un chef de site ne voit que les cameras de son propre site.
// Admin et partenaires voient l'ensemble du parc de cameras.
if ($roleConnecte === 'chef_site') {
    $listeCameras = $modeleCamera->listerParSite($_SESSION['id_site']);
} else {
    $listeCameras = $modeleCamera->listerToutes();
}

$statutsCameras = $modeleCamera->compterParStatut();

$titrePage = 'Videosurveillance';
require __DIR__ . '/../views/cameras/liste.php';
