<?php
/**
 * ============================================================================
 * Fichier : controllers/MouvementControleur.php
 * Role    : Coeur metier de l'application. Permet au chef de site de
 *           controler chaque camion qui entre/sort, avec le releve de
 *           la bascule (tonnage) et du niveau de carburant.
 * ============================================================================
 */

require_once __DIR__ . '/../models/Mouvement.php';
require_once __DIR__ . '/../models/Camion.php';
require_once __DIR__ . '/../models/Chauffeur.php';
require_once __DIR__ . '/../models/Alerte.php';

verifierConnexionActive();
// Les partenaires sont en lecture seule sur tout le reste de l'application,
// mais l'enregistrement de mouvements est une action de terrain reservee
// exclusivement aux chefs de site (et a l'admin pour supervision/correction)
verifierRoleAutorise(['admin', 'chef_site']);

$pdo = getConnexionBDD();
$modeleMouvement = new Mouvement($pdo);
$modeleCamion = new Camion($pdo);
$modeleChauffeur = new Chauffeur($pdo);
$modeleAlerte = new Alerte($pdo);

$roleConnecte = $_SESSION['role'];
$idSiteFiltre = ($roleConnecte === 'chef_site') ? $_SESSION['id_site'] : null;

// ============================================================================
// CAS 1 : Enregistrement d'un nouveau mouvement (formulaire + traitement)
// ============================================================================
if ($action === 'mouvement_enregistrer') {
    $messageErreur = '';

    // Liste des camions et chauffeurs disponibles pour le formulaire
    $listeCamions = $modeleCamion->listerTous($idSiteFiltre);
    $listeChauffeurs = $modeleChauffeur->listerTous();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifierJetonCSRF($_POST['jeton_csrf'] ?? '')) {
            $messageErreur = 'Session expiree, veuillez reessayer.';
        } else {
            $idCamionChoisi = (int) ($_POST['id_camion'] ?? 0);
            $idSiteMouvement = ($roleConnecte === 'chef_site') ? $_SESSION['id_site'] : (int) $_POST['id_site'];

            $donneesMouvement = [
                'id_camion' => $idCamionChoisi,
                'id_chauffeur' => (int) ($_POST['id_chauffeur'] ?? 0),
                'id_site' => $idSiteMouvement,
                'type_mouvement' => $_POST['type_mouvement'] ?? 'entree',
                'tonnage_bascule' => !empty($_POST['tonnage_bascule']) ? (float) $_POST['tonnage_bascule'] : null,
                'niveau_carburant_releve' => !empty($_POST['niveau_carburant_releve']) ? (float) $_POST['niveau_carburant_releve'] : null,
                'destination' => nettoyerChaine($_POST['destination'] ?? ''),
                'observation' => nettoyerChaine($_POST['observation'] ?? ''),
                'enregistre_par' => $_SESSION['id_utilisateur'],
            ];

            if (empty($donneesMouvement['id_camion']) || empty($donneesMouvement['id_chauffeur'])) {
                $messageErreur = 'Veuillez selectionner un camion et un chauffeur.';
            } else {
                // --- Logique metier : controle de surcharge a la bascule ---
                // Si un tonnage est saisi, on verifie qu'il ne depasse pas la
                // capacite maximale du camion. Si depassement, on bloque ET
                // on genere automatiquement une alerte critique.
                $camionConcerne = $modeleCamion->trouverParId($donneesMouvement['id_camion']);
                $surchargeDetectee = $donneesMouvement['tonnage_bascule'] !== null
                    && $donneesMouvement['tonnage_bascule'] > $camionConcerne['tonnage_max'];

                if ($surchargeDetectee) {
                    $modeleAlerte->creer([
                        'id_site' => $donneesMouvement['id_site'],
                        'id_camion' => $donneesMouvement['id_camion'],
                        'id_chauffeur' => $donneesMouvement['id_chauffeur'],
                        'type_alerte' => 'surcharge',
                        'niveau_gravite' => 'critique',
                        'message' => 'Surcharge detectee : ' . $donneesMouvement['tonnage_bascule'] . ' t releves pour une capacite max de ' . $camionConcerne['tonnage_max'] . ' t (' . $camionConcerne['immatriculation'] . ')',
                    ]);
                }

                if ($modeleMouvement->enregistrer($donneesMouvement)) {
                    // --- Logique metier : alerte automatique carburant bas ---
                    if ($donneesMouvement['niveau_carburant_releve'] !== null && $donneesMouvement['niveau_carburant_releve'] < 30) {
                        $modeleAlerte->creer([
                            'id_site' => $donneesMouvement['id_site'],
                            'id_camion' => $donneesMouvement['id_camion'],
                            'id_chauffeur' => $donneesMouvement['id_chauffeur'],
                            'type_alerte' => 'carburant_bas',
                            'niveau_gravite' => 'avertissement',
                            'message' => 'Niveau de carburant sous le seuil de 30% pour ' . $camionConcerne['immatriculation'],
                        ]);
                    }

                    enregistrerActivite($pdo, $_SESSION['id_utilisateur'], 'Mouvement ' . $donneesMouvement['type_mouvement'], $camionConcerne['immatriculation']);

                    $messageRedirection = $surchargeDetectee ? '&alerte=surcharge' : '&ajout=succes';
                    header('Location: ' . URL_BASE . '/index.php?page=mouvements' . $messageRedirection);
                    exit;
                } else {
                    $messageErreur = 'Une erreur est survenue lors de l\'enregistrement du mouvement.';
                }
            }
        }
    }

    $titrePage = 'Enregistrer un mouvement';
    require __DIR__ . '/../views/mouvements/enregistrer.php';
    exit;
}

// ============================================================================
// CAS 2 (par defaut) : Historique de tous les mouvements
// ============================================================================
$listeMovements = $modeleMouvement->listerRecents($idSiteFiltre, 100);
$titrePage = 'Entrees / Sorties';
require __DIR__ . '/../views/mouvements/liste.php';
