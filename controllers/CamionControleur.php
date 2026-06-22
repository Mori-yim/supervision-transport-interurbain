<?php
/**
 * ============================================================================
 * Fichier : controllers/CamionControleur.php
 * Role    : Gere l'affichage de la liste des camions, le detail d'un camion,
 *           et l'ajout d'un nouveau camion a la flotte.
 * ============================================================================
 */

require_once __DIR__ . '/../models/Camion.php';
require_once __DIR__ . '/../models/Site.php';
require_once __DIR__ . '/../models/Mouvement.php';

// Acces reserve aux utilisateurs connectes (les 3 roles peuvent consulter,
// mais seuls admin et chef_site peuvent ajouter, controle plus bas)
verifierConnexionActive();

$pdo = getConnexionBDD();
$modeleCamion = new Camion($pdo);
$modeleSite = new Site($pdo);
$modeleMouvement = new Mouvement($pdo);

$roleConnecte = $_SESSION['role'];
$idSiteFiltre = ($roleConnecte === 'chef_site') ? $_SESSION['id_site'] : null;

// ============================================================================
// CAS 1 : Page d'ajout d'un camion (formulaire + traitement)
// ============================================================================
if ($action === 'camion_ajouter') {
    // Seuls admin et chef de site peuvent ajouter un camion
    verifierRoleAutorise(['admin', 'chef_site']);

    $messageErreur = '';
    $messageSucces = '';
    $tousLesSites = $modeleSite->listerTous();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifierJetonCSRF($_POST['jeton_csrf'] ?? '')) {
            $messageErreur = 'Session expiree, veuillez reessayer.';
        } else {
            // Un chef de site ne peut ajouter un camion que sur SON site
            $idSiteChoisi = ($roleConnecte === 'chef_site') ? $_SESSION['id_site'] : (int) $_POST['id_site_rattachement'];

            $donneesCamion = [
                'immatriculation' => nettoyerChaine($_POST['immatriculation'] ?? ''),
                'marque' => nettoyerChaine($_POST['marque'] ?? ''),
                'modele' => nettoyerChaine($_POST['modele'] ?? ''),
                'type_marchandise' => $_POST['type_marchandise'] ?? 'ciment',
                'tonnage_max' => (float) ($_POST['tonnage_max'] ?? 0),
                'capacite_reservoir_litres' => (int) ($_POST['capacite_reservoir_litres'] ?? 400),
                'niveau_carburant_pourcentage' => (float) ($_POST['niveau_carburant_pourcentage'] ?? 100),
                'id_site_rattachement' => $idSiteChoisi,
                'annee_mise_en_service' => (int) ($_POST['annee_mise_en_service'] ?? date('Y')),
                'statut' => 'disponible',
            ];

            if (empty($donneesCamion['immatriculation']) || empty($donneesCamion['marque']) || $donneesCamion['tonnage_max'] <= 0) {
                $messageErreur = 'Veuillez remplir correctement tous les champs obligatoires.';
            } else {
                if ($modeleCamion->creer($donneesCamion)) {
                    enregistrerActivite($pdo, $_SESSION['id_utilisateur'], 'Ajout camion', $donneesCamion['immatriculation']);
                    header('Location: ' . URL_BASE . '/index.php?page=camions&ajout=succes');
                    exit;
                } else {
                    $messageErreur = 'Une erreur est survenue. L\'immatriculation existe peut-etre deja.';
                }
            }
        }
    }

    $titrePage = 'Ajouter un camion';
    require __DIR__ . '/../views/camions/ajouter.php';
    exit;
}

// ============================================================================
// CAS 2 : Page de detail d'un camion specifique
// ============================================================================
if ($action === 'camion_detail') {
    $idCamion = (int) ($_GET['id'] ?? 0);
    $camion = $modeleCamion->trouverParId($idCamion);

    if (!$camion) {
        http_response_code(404);
        die('Camion introuvable.');
    }

    $historiqueMovements = $modeleMouvement->listerHistoriqueParCamion($idCamion);

    $titrePage = 'Camion ' . $camion['immatriculation'];
    require __DIR__ . '/../views/camions/detail.php';
    exit;
}

// ============================================================================
// CAS 3 (par defaut) : Liste de tous les camions de la flotte
// ============================================================================
$listeCamions = $modeleCamion->listerTous($idSiteFiltre);
$titrePage = 'Flotte de camions';
require __DIR__ . '/../views/camions/liste.php';
