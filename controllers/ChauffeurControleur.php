<?php
/**
 * ============================================================================
 * Fichier : controllers/ChauffeurControleur.php
 * Role    : Gere l'affichage de la liste des chauffeurs, leur fiche
 *           d'identite detaillee, et l'ajout d'un nouveau chauffeur.
 * ============================================================================
 */

require_once __DIR__ . '/../models/Chauffeur.php';

verifierConnexionActive();

$pdo = getConnexionBDD();
$modeleChauffeur = new Chauffeur($pdo);

// ============================================================================
// CAS 1 : Ajout d'un nouveau chauffeur
// ============================================================================
if ($action === 'chauffeur_ajouter') {
    verifierRoleAutorise(['admin', 'chef_site']);

    $messageErreur = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifierJetonCSRF($_POST['jeton_csrf'] ?? '')) {
            $messageErreur = 'Session expiree, veuillez reessayer.';
        } else {
            $donneesChauffeur = [
                'matricule_chauffeur' => !empty($_POST['matricule_chauffeur'])
                    ? nettoyerChaine($_POST['matricule_chauffeur'])
                    : 'CH-' . date('Y') . '-' . str_pad(count($modeleChauffeur->listerTous()) + 1, 3, '0', STR_PAD_LEFT),
                'nom' => nettoyerChaine($_POST['nom'] ?? ''),
                'prenom' => nettoyerChaine($_POST['prenom'] ?? ''),
                'numero_cni' => nettoyerChaine($_POST['numero_cni'] ?? ''),
                'numero_permis' => nettoyerChaine($_POST['numero_permis'] ?? ''),
                'categorie_permis' => nettoyerChaine($_POST['categorie_permis'] ?? ''),
                'date_expiration_permis' => $_POST['date_expiration_permis'] ?? null,
                'telephone' => nettoyerChaine($_POST['telephone'] ?? ''),
                'anciennete_annees' => (int) ($_POST['anciennete_annees'] ?? 0),
                'statut' => 'disponible',
            ];

            $champsObligatoiresRemplis = !empty($donneesChauffeur['nom']) && !empty($donneesChauffeur['prenom'])
                && !empty($donneesChauffeur['numero_cni']) && !empty($donneesChauffeur['numero_permis'])
                && !empty($donneesChauffeur['date_expiration_permis']);

            if (!$champsObligatoiresRemplis) {
                $messageErreur = 'Veuillez remplir tous les champs obligatoires.';
            } else {
                if ($modeleChauffeur->creer($donneesChauffeur)) {
                    enregistrerActivite($pdo, $_SESSION['id_utilisateur'], 'Ajout chauffeur', $donneesChauffeur['nom'] . ' ' . $donneesChauffeur['prenom']);
                    header('Location: ' . URL_BASE . '/index.php?page=chauffeurs&ajout=succes');
                    exit;
                } else {
                    $messageErreur = 'Une erreur est survenue. Le numero de CNI ou de permis existe peut-etre deja.';
                }
            }
        }
    }

    $titrePage = 'Ajouter un chauffeur';
    require __DIR__ . '/../views/chauffeurs/ajouter.php';
    exit;
}

// ============================================================================
// CAS 2 : Detail d'un chauffeur
// ============================================================================
if ($action === 'chauffeur_detail') {
    $idChauffeur = (int) ($_GET['id'] ?? 0);
    $chauffeur = $modeleChauffeur->trouverParId($idChauffeur);

    if (!$chauffeur) {
        http_response_code(404);
        die('Chauffeur introuvable.');
    }

    // Calcul du nombre de jours restants avant expiration du permis,
    // utilise dans la vue pour afficher une alerte visuelle si necessaire
    $joursAvantExpirationPermis = (int) ((strtotime($chauffeur['date_expiration_permis']) - time()) / 86400);

    $titrePage = 'Chauffeur ' . $chauffeur['nom'];
    require __DIR__ . '/../views/chauffeurs/detail.php';
    exit;
}

// ============================================================================
// CAS 3 (par defaut) : Liste de tous les chauffeurs
// ============================================================================
$listeChauffeurs = $modeleChauffeur->listerTous();
$titrePage = 'Chauffeurs';
require __DIR__ . '/../views/chauffeurs/liste.php';
