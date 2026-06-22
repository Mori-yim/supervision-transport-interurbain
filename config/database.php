<?php
/**
 * ============================================================================
 * Fichier : config/database.php
 * Role    : Centraliser la connexion a la base de donnees MySQL via PDO.
 *
 * Pourquoi PDO et pas mysqli ?
 * - PDO supporte les requetes preparees nativement (protection contre les
 *   injections SQL), ce qui est indispensable pour une application qui va
 *   manipuler des donnees sensibles (positions GPS, identites, finances).
 * - PDO est independant du moteur de base de donnees (portabilite).
 * ============================================================================
 */

// On regroupe les parametres de connexion dans des constantes pour pouvoir
// les modifier facilement (par exemple lors d'un deploiement en production)
// sans avoir a chercher dans tout le code.
define('DB_HOTE', 'localhost');
define('DB_NOM', 'tadpele_cam');
define('DB_UTILISATEUR', 'root');
define('DB_MOT_DE_PASSE', '');     // A renseigner en production
define('DB_CHARSET', 'utf8mb4');   // utf8mb4 pour supporter tous les caracteres (accents, emojis...)

/**
 * Fonction getConnexionBDD()
 * Cette fonction renvoie un objet PDO connecte a la base de donnees.
 * On utilise une fonction (plutot qu'une connexion globale ouverte partout)
 * pour pouvoir reutiliser la meme logique dans tous les modeles.
 */
function getConnexionBDD()
{
    // "static" permet de ne creer la connexion qu'une seule fois par requete
    // HTTP, meme si la fonction est appelee plusieurs fois (mini pattern singleton)
    static $connexionPDO = null;

    if ($connexionPDO === null) {
        // Construction du DSN (Data Source Name) : la chaine qui decrit
        // comment se connecter a la base de donnees
        $dsn = "mysql:host=" . DB_HOTE . ";dbname=" . DB_NOM . ";charset=" . DB_CHARSET;

        // Options de securite et de confort pour PDO
        $optionsPDO = [
            // Les erreurs SQL deviennent des exceptions PHP (faciles a attraper)
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            // Les resultats sont renvoyes sous forme de tableaux associatifs
            // (cle = nom de colonne), plus lisible que des tableaux numeriques
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            // Desactive l'emulation des requetes preparees : les requetes
            // preparees sont alors VRAIMENT executees cote serveur MySQL,
            // ce qui renforce la protection contre les injections SQL
            PDO::ATTR_EMULATE_PREPARES => false,

            // IMPORTANT : quand l'emulation des requetes preparees est
            // desactivee (ligne ci-dessus, pour la securite), MySQL renvoie
            // les colonnes numeriques (INT, DECIMAL...) sous forme de
            // CHAINES DE CARACTERES plutot que de vrais nombres PHP.
            // Sur PHP 8.1 et plus (version par defaut des WampServer recents),
            // cela provoque des erreurs fatales (TypeError) avec des fonctions
            // comme number_format() ou des comparaisons numeriques strictes.
            // Cette option force PDO a convertir automatiquement les colonnes
            // numeriques en veritables int/float PHP, ce qui regle le probleme
            // a la source plutot que de devoir caster manuellement partout.
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ];

        try {
            // Tentative de connexion a la base de donnees
            $connexionPDO = new PDO($dsn, DB_UTILISATEUR, DB_MOT_DE_PASSE, $optionsPDO);
        } catch (PDOException $erreur) {
            // En cas d'echec, on arrete tout proprement sans exposer
            // d'informations sensibles (mot de passe, structure de la BDD...)
            error_log('Erreur de connexion BDD : ' . $erreur->getMessage());
            die('Erreur : impossible de se connecter a la base de donnees. Veuillez contacter l\'administrateur.');
        }
    }

    return $connexionPDO;
}
