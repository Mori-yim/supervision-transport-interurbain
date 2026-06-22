<?php
/**
 * ============================================================================
 * Fichier : controllers/ApiControleur.php
 * Role    : Petite API interne, en JSON, consommee uniquement par le
 *           JavaScript de l'application (pas destinee a un usage externe).
 *           Utilisee pour rafraichir la carte GPS et le badge d'alertes
 *           sans recharger la page entiere (experience plus dynamique).
 * ============================================================================
 */

require_once __DIR__ . '/../models/PositionGPS.php';
require_once __DIR__ . '/../models/Alerte.php';

verifierConnexionActive();

// On indique au navigateur que la reponse est du JSON, pas du HTML
header('Content-Type: application/json; charset=utf-8');

$pdo = getConnexionBDD();

if ($action === 'api_positions') {
    // Renvoie les dernieres positions GPS connues de tous les camions en route
    $modelePosition = new PositionGPS($pdo);
    $positions = $modelePosition->obtenirDernieresPositions();

    echo json_encode([
        'succes' => true,
        'positions' => $positions,
        'heure_serveur' => date('H:i:s'),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'api_alertes') {
    // Renvoie le nombre d'alertes non lues, pour mettre a jour le badge
    // de notification dans la sidebar sans recharger la page
    $modeleAlerte = new Alerte($pdo);
    $idSiteFiltre = ($_SESSION['role'] === 'chef_site') ? $_SESSION['id_site'] : null;

    echo json_encode([
        'succes' => true,
        'total_non_lues' => $modeleAlerte->compterNonLues($idSiteFiltre),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Action API inconnue
http_response_code(400);
echo json_encode(['succes' => false, 'message' => 'Action API inconnue.']);
