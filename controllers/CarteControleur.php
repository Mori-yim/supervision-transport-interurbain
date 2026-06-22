<?php
/**
 * ============================================================================
 * Fichier : controllers/CarteControleur.php
 * Role    : Affiche la carte de geolocalisation (Leaflet + OpenStreetMap)
 *           montrant la position en temps reel de chaque chauffeur en
 *           mission, ainsi que les sites logistiques.
 *
 * Les positions affichees au chargement viennent de la base de donnees ;
 * elles sont ensuite rafraichies automatiquement en AJAX via ApiControleur.php
 * (voir public/js/application.js, fonction demarrerSuiviCarte).
 * ============================================================================
 */

require_once __DIR__ . '/../models/PositionGPS.php';
require_once __DIR__ . '/../models/Site.php';

verifierConnexionActive();

$pdo = getConnexionBDD();
$modelePosition = new PositionGPS($pdo);
$modeleSite = new Site($pdo);

$dernieresPositions = $modelePosition->obtenirDernieresPositions();
$tousLesSites = $modeleSite->listerTous();

$titrePage = 'Suivi GPS temps reel';
require __DIR__ . '/../views/carte/suivi.php';
