<?php
/**
 * ============================================================================
 * Fichier : config/securite.php
 * Role    : Regrouper toutes les fonctions transversales de securite :
 *           verification de connexion, controle des roles, protection CSRF,
 *           deconnexion automatique apres inactivite.
 *
 * Ce fichier doit etre inclus en tout debut de chaque controleur qui
 * necessite une authentification (donc presque tous, sauf la page de login).
 * ============================================================================
 */

require_once __DIR__ . '/app.php';

/**
 * verifierConnexionActive()
 * Verifie que l'utilisateur est bien connecte. Si ce n'est pas le cas,
 * on le redirige immediatement vers la page de connexion.
 * Gere egalement la deconnexion automatique en cas d'inactivite prolongee
 * (regle de securite classique en environnement bancaire/logistique sensible).
 */
function verifierConnexionActive()
{
    // Si aucune session utilisateur n'existe, retour force vers le login
    if (!isset($_SESSION['id_utilisateur'])) {
        header('Location: ' . URL_BASE . '/index.php?page=connexion');
        exit;
    }

    // Calcul du temps ecoule depuis la derniere action de l'utilisateur
    if (isset($_SESSION['derniere_activite'])) {
        $tempsInactif = time() - $_SESSION['derniere_activite'];

        if ($tempsInactif > DUREE_MAX_INACTIVITE) {
            // Trop longtemps inactif : on detruit la session par securite
            session_unset();
            session_destroy();
            header('Location: ' . URL_BASE . '/index.php?page=connexion&motif=session_expiree');
            exit;
        }
    }

    // On met a jour l'horodatage de derniere activite a chaque requete
    $_SESSION['derniere_activite'] = time();
}

/**
 * verifierRoleAutorise($rolesAutorises)
 * Controle que le role de l'utilisateur connecte fait partie des roles
 * autorises a acceder a la page demandee.
 *
 * @param array $rolesAutorises Liste des roles ayant le droit d'acces,
 *                               ex : ['admin', 'chef_site']
 */
function verifierRoleAutorise(array $rolesAutorises)
{
    // On s'assure d'abord que l'utilisateur est bien connecte
    verifierConnexionActive();

    // Si son role n'est pas dans la liste autorisee, on bloque l'acces
    if (!in_array($_SESSION['role'], $rolesAutorises, true)) {
        http_response_code(403);
        die('<h2>Acces refuse</h2><p>Vous n\'avez pas les autorisations necessaires pour consulter cette page.</p>');
    }
}

/**
 * genererJetonCSRF()
 * Genere (ou reutilise) un jeton unique stocke en session, a inserer dans
 * tous les formulaires sensibles (ajout/modification/suppression).
 * Ce jeton empeche les attaques CSRF (Cross-Site Request Forgery), ou un
 * site malveillant tenterait de soumettre un formulaire a la place de
 * l'utilisateur a son insu.
 */
function genererJetonCSRF()
{
    if (empty($_SESSION['jeton_csrf'])) {
        // bin2hex(random_bytes()) genere une chaine aleatoire cryptographiquement sure
        $_SESSION['jeton_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['jeton_csrf'];
}

/**
 * verifierJetonCSRF($jetonRecu)
 * Compare le jeton recu dans le formulaire avec celui stocke en session.
 * hash_equals() est utilise plutot que "===" pour eviter les attaques par
 * timing (l'attaquant ne peut pas deviner le jeton en mesurant le temps
 * de reponse du serveur).
 */
function verifierJetonCSRF($jetonRecu)
{
    if (empty($_SESSION['jeton_csrf']) || empty($jetonRecu)) {
        return false;
    }
    return hash_equals($_SESSION['jeton_csrf'], $jetonRecu);
}

/**
 * nettoyerChaine($valeur)
 * Petite fonction d'aide pour nettoyer les entrees utilisateur avant
 * affichage (protection contre les failles XSS - Cross-Site Scripting).
 * htmlspecialchars() convertit les caracteres speciaux HTML en entites
 * (ex : < devient &lt;) pour qu'ils ne soient jamais interpretes comme
 * du code par le navigateur.
 */
function nettoyerChaine($valeur)
{
    return htmlspecialchars(trim($valeur ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * enregistrerActivite($pdo, $idUtilisateur, $action, $details = null)
 * Trace toute action sensible dans la table journal_activite.
 * Important pour la tracabilite exigee dans un contexte bancaire/logistique.
 */
function enregistrerActivite($pdo, $idUtilisateur, $action, $details = null)
{
    $requete = $pdo->prepare(
        "INSERT INTO journal_activite (id_utilisateur, action, details, adresse_ip)
         VALUES (:id_utilisateur, :action, :details, :adresse_ip)"
    );
    $requete->execute([
        ':id_utilisateur' => $idUtilisateur,
        ':action' => $action,
        ':details' => $details,
        ':adresse_ip' => $_SERVER['REMOTE_ADDR'] ?? 'inconnue',
    ]);
}
