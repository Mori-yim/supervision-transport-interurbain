<?php
/**
 * ============================================================================
 * Fichier : controllers/UtilisateurControleur.php
 * Role    : Gestion des comptes utilisateurs (admin, chefs de site,
 *           partenaires). Reserve exclusivement a l'administrateur.
 * ============================================================================
 */

require_once __DIR__ . '/../models/Utilisateur.php';
require_once __DIR__ . '/../models/Site.php';

verifierConnexionActive();
verifierRoleAutorise(['admin']);

$pdo = getConnexionBDD();
$modeleUtilisateur = new Utilisateur($pdo);
$modeleSite = new Site($pdo);

// ============================================================================
// Traitement rapide : activer/suspendre un compte (lien direct, pas de page dediee)
// ============================================================================
if (isset($_GET['changer_statut']) && isset($_GET['id'])) {
    $idCible = (int) $_GET['id'];
    $nouveauStatut = $_GET['changer_statut'] === 'suspendre' ? 'suspendu' : 'actif';

    // On empeche un admin de se suspendre lui-meme par erreur
    if ($idCible !== (int) $_SESSION['id_utilisateur']) {
        $modeleUtilisateur->changerStatut($idCible, $nouveauStatut);
        enregistrerActivite($pdo, $_SESSION['id_utilisateur'], 'Changement statut compte #' . $idCible, $nouveauStatut);
    }

    header('Location: ' . URL_BASE . '/index.php?page=utilisateurs');
    exit;
}

// ============================================================================
// CAS 1 : Ajout d'un nouvel utilisateur
// ============================================================================
if ($action === 'utilisateur_ajouter') {
    $messageErreur = '';
    $tousLesSites = $modeleSite->listerTous();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifierJetonCSRF($_POST['jeton_csrf'] ?? '')) {
            $messageErreur = 'Session expiree, veuillez reessayer.';
        } else {
            $roleChoisi = $_POST['role'] ?? 'partenaire';

            $donneesUtilisateur = [
                'nom_complet' => nettoyerChaine($_POST['nom_complet'] ?? ''),
                'email' => filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL),
                'mot_de_passe' => $_POST['mot_de_passe'] ?? '',
                'role' => $roleChoisi,
                'telephone' => nettoyerChaine($_POST['telephone'] ?? ''),
                // Le site n'a de sens que pour un chef de site
                'id_site' => ($roleChoisi === 'chef_site') ? (int) $_POST['id_site'] : null,
                // L'entreprise n'a de sens que pour un partenaire
                'entreprise_partenaire' => ($roleChoisi === 'partenaire') ? nettoyerChaine($_POST['entreprise_partenaire'] ?? '') : null,
            ];

            $emailValide = filter_var($donneesUtilisateur['email'], FILTER_VALIDATE_EMAIL);
            $motDePasseSuffisammentLong = strlen($donneesUtilisateur['mot_de_passe']) >= 8;

            if (empty($donneesUtilisateur['nom_complet']) || !$emailValide) {
                $messageErreur = 'Veuillez renseigner un nom complet et un email valide.';
            } elseif (!$motDePasseSuffisammentLong) {
                $messageErreur = 'Le mot de passe doit contenir au moins 8 caracteres.';
            } elseif ($modeleUtilisateur->trouverParEmail($donneesUtilisateur['email'])) {
                $messageErreur = 'Cet email est deja utilise par un autre compte.';
            } else {
                if ($modeleUtilisateur->creer($donneesUtilisateur)) {
                    enregistrerActivite($pdo, $_SESSION['id_utilisateur'], 'Creation compte', $donneesUtilisateur['email']);
                    header('Location: ' . URL_BASE . '/index.php?page=utilisateurs&ajout=succes');
                    exit;
                } else {
                    $messageErreur = 'Une erreur est survenue lors de la creation du compte.';
                }
            }
        }
    }

    $titrePage = 'Ajouter un utilisateur';
    require __DIR__ . '/../views/utilisateurs/ajouter.php';
    exit;
}

// ============================================================================
// CAS 2 (par defaut) : Liste de tous les utilisateurs
// ============================================================================
$listeUtilisateurs = $modeleUtilisateur->listerTous();
$titrePage = 'Comptes utilisateurs';
require __DIR__ . '/../views/utilisateurs/liste.php';
