<?php
/**
 * ============================================================================
 * Fichier : controllers/TableauBordControleur.php
 * Role    : Page d'accueil apres connexion. Prepare les indicateurs cles
 *           selon le role connecte, puis transmet ces donnees a la vue :
 *           - admin       : vue globale de tous les sites
 *           - chef_site   : vue filtree sur son site uniquement
 *           - partenaire  : vue synthetique en lecture seule
 *
 * Respect strict du decoupage MVC : ce fichier ne contient AUCUN HTML.
 * Il prepare uniquement les variables, puis delegue l'affichage a la vue.
 * ============================================================================
 */

require_once __DIR__ . '/../models/Camion.php';
require_once __DIR__ . '/../models/Chauffeur.php';
require_once __DIR__ . '/../models/Mouvement.php';
require_once __DIR__ . '/../models/Alerte.php';
require_once __DIR__ . '/../models/Camera.php';
require_once __DIR__ . '/../models/Site.php';

// Seuls les utilisateurs connectes (peu importe le role) peuvent voir cette page
verifierConnexionActive();

$pdo = getConnexionBDD();
$modeleCamion = new Camion($pdo);
$modeleChauffeur = new Chauffeur($pdo);
$modeleMouvement = new Mouvement($pdo);
$modeleAlerte = new Alerte($pdo);
$modeleCamera = new Camera($pdo);
$modeleSite = new Site($pdo);

$roleConnecte = $_SESSION['role'];
// Pour un chef de site, on filtre toutes les donnees sur SON site uniquement.
// Pour admin et partenaire, on garde une vue globale (id_site = null = pas de filtre)
$idSiteFiltre = ($roleConnecte === 'chef_site') ? $_SESSION['id_site'] : null;

// --- Recuperation de tous les indicateurs necessaires a la vue ---
$statutsCamions = $modeleCamion->compterParStatut($idSiteFiltre);
$camionsCarburantBas = $modeleCamion->listerCarburantBas(30);
$alertesNonLues = $modeleAlerte->listerNonLues($idSiteFiltre);
$statutsCameras = $modeleCamera->compterParStatut();
$tousLesSites = $modeleSite->listerTous();

// Tonnage transporte sur les 7 derniers jours, indicateur cle pour les partenaires
$tonnageSemaine = $modeleMouvement->calculerTonnageTotalPeriode(
    date('Y-m-d', strtotime('-7 days')),
    date('Y-m-d H:i:s'),
    $idSiteFiltre
);

// Derniers mouvements pour le tableau d'activite recente
$derniersMovements = $modeleMouvement->listerRecents($idSiteFiltre, 8);

// Total de camions et chauffeurs pour les cartes statistiques
$totalCamions = array_sum($statutsCamions);
$totalChauffeurs = count($modeleChauffeur->listerTous());

// Nom du site filtre (pour l'affichage du fil d'ariane chez un chef de site)
$nomSiteFiltre = '';
if ($idSiteFiltre !== null) {
    foreach ($tousLesSites as $site) {
        if ($site['id_site'] == $idSiteFiltre) {
            $nomSiteFiltre = $site['nom_site'];
            break;
        }
    }
}

$titrePage = 'Tableau de bord';
require __DIR__ . '/../views/tableau_bord.php';
