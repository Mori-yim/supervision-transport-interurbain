<?php
/**
 * ============================================================================
 * Fichier : controllers/AuthControleur.php
 * Role    : Gere la connexion et la deconnexion des utilisateurs.
 *
 * C'est la porte d'entree de l'application : aucune donnee sensible
 * (camions, chauffeurs, positions GPS) n'est accessible sans etre passe
 * par ce controleur avec des identifiants valides.
 * ============================================================================
 */

require_once __DIR__ . '/../models/Utilisateur.php';

$pdo = getConnexionBDD();
$modeleUtilisateur = new Utilisateur($pdo);

// On distingue deux actions possibles selon la route appelee
if ($action === 'deconnexion') {
    // --- DECONNEXION ---
    // On detruit completement la session pour effacer toute trace de connexion
    if (isset($_SESSION['id_utilisateur'])) {
        enregistrerActivite($pdo, $_SESSION['id_utilisateur'], 'Deconnexion');
    }
    session_unset();
    session_destroy();
    header('Location: ' . URL_BASE . '/index.php?page=connexion');
    exit;
}

// --- CONNEXION ---
$messageErreur = '';

// Si l'utilisateur est deja connecte, on ne lui remontre pas le formulaire
if (isset($_SESSION['id_utilisateur'])) {
    header('Location: ' . URL_BASE . '/index.php?page=tableau_bord');
    exit;
}

// Traitement du formulaire de connexion (methode POST uniquement)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Verification du jeton CSRF AVANT tout traitement : si le jeton est
    // invalide, on refuse la requete (probable tentative d'attaque)
    if (!verifierJetonCSRF($_POST['jeton_csrf'] ?? '')) {
        $messageErreur = 'Session expiree, veuillez reessayer.';
    } else {
        // Recuperation et nettoyage des champs saisis
        $emailSaisi = nettoyerChaine($_POST['email'] ?? '');
        $motDePasseSaisi = $_POST['mot_de_passe'] ?? '';

        if (empty($emailSaisi) || empty($motDePasseSaisi)) {
            $messageErreur = 'Veuillez renseigner votre email et votre mot de passe.';
        } else {
            // Verification des identifiants face a la base de donnees
            $utilisateurTrouve = $modeleUtilisateur->verifierIdentifiants($emailSaisi, $motDePasseSaisi);

            if ($utilisateurTrouve) {
                // Identifiants corrects : on regenere l'identifiant de session
                // (protection contre la fixation de session, une faille classique)
                session_regenerate_id(true);

                // On stocke les informations essentielles en session
                $_SESSION['id_utilisateur'] = $utilisateurTrouve['id_utilisateur'];
                $_SESSION['nom_complet'] = $utilisateurTrouve['nom_complet'];
                $_SESSION['role'] = $utilisateurTrouve['role'];
                $_SESSION['id_site'] = $utilisateurTrouve['id_site'];
                $_SESSION['photo_profil'] = $utilisateurTrouve['photo_profil'];
                $_SESSION['derniere_activite'] = time();

                // Tracabilite : on enregistre la connexion reussie dans le journal
                $modeleUtilisateur->mettreAJourDerniereConnexion($utilisateurTrouve['id_utilisateur']);
                enregistrerActivite($pdo, $utilisateurTrouve['id_utilisateur'], 'Connexion reussie');

                // Redirection vers le tableau de bord
                header('Location: ' . URL_BASE . '/index.php?page=tableau_bord');
                exit;
            } else {
                // On reste volontairement vague sur la cause de l'echec
                // (ne pas reveler si c'est l'email ou le mot de passe qui est faux,
                // pour ne pas faciliter les attaques par enumeration de comptes)
                $messageErreur = 'Email ou mot de passe incorrect.';
            }
        }
    }
}

// On affiche la vue du formulaire de connexion
require __DIR__ . '/../views/auth/connexion.php';
