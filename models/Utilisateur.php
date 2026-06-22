<?php
/**
 * ============================================================================
 * Fichier : models/Utilisateur.php
 * Role    : Toutes les operations en base de donnees liees aux utilisateurs
 *           (connexion, recuperation de profil, gestion des comptes).
 *
 * Dans notre architecture MVC, un "Modele" ne fait QUE parler a la base de
 * donnees. Il ne contient jamais de HTML, ni de logique d'affichage : ca,
 * c'est le role des vues. Cette separation rend le code plus facile a
 * maintenir et a tester.
 * ============================================================================
 */

class Utilisateur
{
    // Propriete privee qui contiendra la connexion PDO partagee
    private $pdo;

    /**
     * Le constructeur recoit la connexion PDO depuis l'exterieur
     * (on parle d'injection de dependance). Cela evite que chaque modele
     * recree sa propre connexion a la base.
     */
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * trouverParEmail($email)
     * Recherche un utilisateur par son adresse email (utilise pour le login).
     * On utilise une requete preparee avec parametre nomme pour empecher
     * toute injection SQL.
     */
    public function trouverParEmail($email)
    {
        $requete = $this->pdo->prepare(
            "SELECT * FROM utilisateurs WHERE email = :email LIMIT 1"
        );
        $requete->execute([':email' => $email]);

        // fetch() renvoie false si aucune ligne n'est trouvee
        return $requete->fetch();
    }

    /**
     * verifierIdentifiants($email, $motDePasseSaisi)
     * Verifie la combinaison email/mot de passe lors de la connexion.
     * On ne compare JAMAIS de mots de passe en clair : on utilise
     * password_verify() qui compare le mot de passe saisi avec le hash
     * stocke en base (genere a l'origine par password_hash()).
     *
     * @return array|false Les donnees de l'utilisateur si l'authentification
     *                      reussit, false sinon.
     */
    public function verifierIdentifiants($email, $motDePasseSaisi)
    {
        $utilisateur = $this->trouverParEmail($email);

        // On verifie d'abord que le compte existe et qu'il est actif
        if (!$utilisateur || $utilisateur['statut_compte'] !== 'actif') {
            return false;
        }

        // password_verify() compare le mot de passe saisi avec le hash stocke
        if (password_verify($motDePasseSaisi, $utilisateur['mot_de_passe'])) {
            return $utilisateur;
        }

        return false;
    }

    /**
     * mettreAJourDerniereConnexion($idUtilisateur)
     * Enregistre la date/heure de la connexion reussie, utile pour le
     * suivi de securite (detecter des connexions inhabituelles).
     */
    public function mettreAJourDerniereConnexion($idUtilisateur)
    {
        $requete = $this->pdo->prepare(
            "UPDATE utilisateurs SET derniere_connexion = NOW() WHERE id_utilisateur = :id"
        );
        $requete->execute([':id' => $idUtilisateur]);
    }

    /**
     * trouverParId($idUtilisateur)
     * Recupere les informations completes d'un utilisateur via son identifiant.
     * Utilise par exemple pour afficher la fiche profil.
     */
    public function trouverParId($idUtilisateur)
    {
        $requete = $this->pdo->prepare(
            "SELECT u.*, s.nom_site
             FROM utilisateurs u
             LEFT JOIN sites s ON u.id_site = s.id_site
             WHERE u.id_utilisateur = :id LIMIT 1"
        );
        $requete->execute([':id' => $idUtilisateur]);
        return $requete->fetch();
    }

    /**
     * listerTous()
     * Renvoie la liste de tous les utilisateurs de l'application,
     * reserve a l'espace administrateur pour la gestion des comptes.
     */
    public function listerTous()
    {
        $requete = $this->pdo->query(
            "SELECT u.*, s.nom_site
             FROM utilisateurs u
             LEFT JOIN sites s ON u.id_site = s.id_site
             ORDER BY u.date_creation DESC"
        );
        return $requete->fetchAll();
    }

    /**
     * creer($donnees)
     * Insere un nouvel utilisateur (creation de compte par l'admin).
     * Le mot de passe est hache avant d'etre transmis a cette methode.
     */
    public function creer($donnees)
    {
        $requete = $this->pdo->prepare(
            "INSERT INTO utilisateurs
                (nom_complet, email, mot_de_passe, role, telephone, id_site, entreprise_partenaire)
             VALUES
                (:nom_complet, :email, :mot_de_passe, :role, :telephone, :id_site, :entreprise_partenaire)"
        );

        return $requete->execute([
            ':nom_complet' => $donnees['nom_complet'],
            ':email' => $donnees['email'],
            ':mot_de_passe' => password_hash($donnees['mot_de_passe'], PASSWORD_BCRYPT),
            ':role' => $donnees['role'],
            ':telephone' => $donnees['telephone'] ?? null,
            ':id_site' => $donnees['id_site'] ?? null,
            ':entreprise_partenaire' => $donnees['entreprise_partenaire'] ?? null,
        ]);
    }

    /**
     * changerStatut($idUtilisateur, $nouveauStatut)
     * Permet a l'admin d'activer ou de suspendre un compte rapidement
     * (par exemple si un employe quitte l'entreprise).
     */
    public function changerStatut($idUtilisateur, $nouveauStatut)
    {
        $requete = $this->pdo->prepare(
            "UPDATE utilisateurs SET statut_compte = :statut WHERE id_utilisateur = :id"
        );
        return $requete->execute([':statut' => $nouveauStatut, ':id' => $idUtilisateur]);
    }
}
