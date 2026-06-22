<?php
/**
 * ============================================================================
 * Fichier : controllers/RapportControleur.php
 * Role    : Page de synthese statistique destinee surtout aux partenaires
 *           (comme BGFI Bank) qui veulent suivre la performance du reseau
 *           sans avoir a interpreter des tableaux bruts.
 * ============================================================================
 */

require_once __DIR__ . '/../models/Mouvement.php';
require_once __DIR__ . '/../models/Camion.php';
require_once __DIR__ . '/../models/Site.php';

verifierConnexionActive();

$pdo = getConnexionBDD();
$modeleMouvement = new Mouvement($pdo);
$modeleCamion = new Camion($pdo);
$modeleSite = new Site($pdo);

$roleConnecte = $_SESSION['role'];
$idSiteFiltre = ($roleConnecte === 'chef_site') ? $_SESSION['id_site'] : null;

// --- Tonnage transporte sur differentes periodes, pour donner une tendance ---
$tonnageAujourdhui = $modeleMouvement->calculerTonnageTotalPeriode(date('Y-m-d 00:00:00'), date('Y-m-d 23:59:59'), $idSiteFiltre);
$tonnageSemaine = $modeleMouvement->calculerTonnageTotalPeriode(date('Y-m-d', strtotime('-7 days')), date('Y-m-d H:i:s'), $idSiteFiltre);
$tonnageMois = $modeleMouvement->calculerTonnageTotalPeriode(date('Y-m-d', strtotime('-30 days')), date('Y-m-d H:i:s'), $idSiteFiltre);

// --- Repartition de la flotte par statut, pour le graphique en anneau ---
$statutsCamions = $modeleCamion->compterParStatut($idSiteFiltre);

// --- Mouvements du jour (entrees vs sorties) ---
$mouvementsDuJour = $modeleMouvement->compterMouvementsDuJour($idSiteFiltre);

// --- Liste de tous les sites, pour permettre un filtre cote partenaire/admin ---
$tousLesSites = $modeleSite->listerTous();

$titrePage = 'Rapports & statistiques';
require __DIR__ . '/../views/rapports/synthese.php';
