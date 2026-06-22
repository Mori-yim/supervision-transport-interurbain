<?php
/**
 * ============================================================================
 * Fichier : test_diagnostic.php
 * Role    : Fichier de diagnostic AUTONOME, sans aucune dependance au reste
 *           de l'application. Sert uniquement a verifier que PHP fonctionne
 *           correctement sur le serveur, en dehors de tout le code TADPELE CAM.
 *
 * UTILISATION : ouvrir http://localhost:8083/tadpele/test_diagnostic.php
 * dans le navigateur. Si CETTE page est blanche aussi, le probleme vient
 * de la configuration WampServer elle-meme, pas du code de l'application.
 *
 * A SUPPRIMER apres le diagnostic (ne jamais laisser ce fichier en ligne
 * sur un serveur de production, il revele des informations sensibles).
 * ============================================================================
 */

// On force egalement ici l'affichage des erreurs, au cas ou
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>Diagnostic TADPELE CAM</h1>";
echo "<p>Si vous lisez ce message, PHP fonctionne correctement sur ce serveur.</p>";

echo "<h2>1. Informations PHP</h2>";
echo "<pre>";
echo "Version PHP : " . phpversion() . "\n";
echo "display_errors (ini) : " . ini_get('display_errors') . "\n";
echo "log_errors (ini) : " . ini_get('log_errors') . "\n";
echo "error_log (chemin) : " . (ini_get('error_log') ?: '(non defini, utilise le log par defaut du serveur)') . "\n";
echo "</pre>";

echo "<h2>2. Extensions chargees</h2>";
echo "<pre>";
echo "PDO disponible : " . (extension_loaded('pdo') ? 'OUI' : 'NON - PROBLEME') . "\n";
echo "PDO MySQL disponible : " . (extension_loaded('pdo_mysql') ? 'OUI' : 'NON - PROBLEME CRITIQUE') . "\n";
echo "Session disponible : " . (extension_loaded('session') ? 'OUI' : 'NON - PROBLEME') . "\n";
echo "</pre>";

echo "<h2>3. Test de connexion a la base de donnees</h2>";
echo "<pre>";
try {
    $testPdo = new PDO('mysql:host=localhost;dbname=tadpele_cam;charset=utf8mb4', 'root', '');
    echo "Connexion BDD : REUSSIE\n";
    $resultat = $testPdo->query('SELECT COUNT(*) AS total FROM utilisateurs')->fetch();
    echo "Nombre d'utilisateurs en base : " . $resultat['total'] . "\n";
} catch (PDOException $e) {
    echo "Connexion BDD : ECHEC\n";
    echo "Message d'erreur : " . $e->getMessage() . "\n";
}
echo "</pre>";

echo "<h2>4. Test de session</h2>";
echo "<pre>";
try {
    session_start();
    $_SESSION['test'] = 'valeur_test';
    echo "Demarrage de session : REUSSI\n";
    echo "Chemin de sauvegarde session (session.save_path) : " . (ini_get('session.save_path') ?: '(repertoire temporaire par defaut du systeme)') . "\n";
} catch (Throwable $e) {
    echo "Demarrage de session : ECHEC\n";
    echo "Message d'erreur : " . $e->getMessage() . "\n";
}
echo "</pre>";

echo "<h2>5. Test d'inclusion d'un fichier de l'application</h2>";
echo "<pre>";
try {
    $cheminTest = __DIR__ . '/config/database.php';
    if (file_exists($cheminTest)) {
        echo "Fichier config/database.php : TROUVE\n";
        require $cheminTest;
        echo "Inclusion de config/database.php : REUSSIE\n";
        $pdoApplication = getConnexionBDD();
        echo "Appel de getConnexionBDD() : REUSSI\n";
    } else {
        echo "Fichier config/database.php : INTROUVABLE (chemin teste : $cheminTest)\n";
    }
} catch (Throwable $e) {
    echo "ERREUR : " . $e->getMessage() . "\n";
    echo "Fichier : " . $e->getFile() . " ligne " . $e->getLine() . "\n";
}
echo "</pre>";

echo "<h2>6. Test complet du routeur principal</h2>";
echo "<p>Tentative de chargement du tableau de bord complet ci-dessous :</p>";
echo "<hr>";

try {
    $_SESSION['id_utilisateur'] = 1;
    $_SESSION['nom_complet'] = 'Test Diagnostic';
    $_SESSION['role'] = 'admin';
    $_SESSION['id_site'] = null;
    $_SESSION['photo_profil'] = 'default-avatar.png';
    $_SESSION['derniere_activite'] = time();

    $action = 'tableau_bord';
    require __DIR__ . '/controllers/TableauBordControleur.php';
} catch (Throwable $e) {
    echo "<pre style='background:#fee;padding:20px;border:2px solid red;'>";
    echo "ERREUR ATTRAPEE :\n";
    echo "Message : " . htmlspecialchars($e->getMessage()) . "\n";
    echo "Fichier : " . htmlspecialchars($e->getFile()) . "\n";
    echo "Ligne : " . $e->getLine() . "\n";
    echo "Trace :\n" . htmlspecialchars($e->getTraceAsString()) . "\n";
    echo "</pre>";
}
