<?php
/**
 * ============================================================================
 * Fichier : models/Chauffeur.php
 * Role    : Operations en base de donnees liees aux chauffeurs
 *           (identite, permis, statut, note de securite).
 * ============================================================================
 */

class Chauffeur
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * listerTous()
     * Renvoie la liste complete des chauffeurs enregistres dans le systeme.
     */
    public function listerTous()
    {
        $requete = $this->pdo->query(
            "SELECT * FROM chauffeurs ORDER BY nom ASC, prenom ASC"
        );
        return $requete->fetchAll();
    }

    /**
     * trouverParId($idChauffeur)
     * Recupere la fiche complete d'un chauffeur (identite, permis, historique).
     */
    public function trouverParId($idChauffeur)
    {
        $requete = $this->pdo->prepare(
            "SELECT * FROM chauffeurs WHERE id_chauffeur = :id LIMIT 1"
        );
        $requete->execute([':id' => $idChauffeur]);
        return $requete->fetch();
    }

    /**
     * listerPermisExpirantBientot($joursAvantExpiration = 30)
     * Renvoie les chauffeurs dont le permis de conduire arrive a expiration
     * dans les N prochains jours. Tres utile pour anticiper les renouvellements
     * et eviter qu'un chauffeur prenne la route avec un permis perime.
     */
    public function listerPermisExpirantBientot($joursAvantExpiration = 30)
    {
        $requete = $this->pdo->prepare(
            "SELECT * FROM chauffeurs
             WHERE date_expiration_permis <= DATE_ADD(CURDATE(), INTERVAL :jours DAY)
             ORDER BY date_expiration_permis ASC"
        );
        $requete->execute([':jours' => $joursAvantExpiration]);
        return $requete->fetchAll();
    }

    /**
     * creer($donnees)
     * Enregistre un nouveau chauffeur dans le systeme.
     */
    public function creer($donnees)
    {
        $requete = $this->pdo->prepare(
            "INSERT INTO chauffeurs
                (matricule_chauffeur, nom, prenom, numero_cni, numero_permis,
                 categorie_permis, date_expiration_permis, telephone, anciennete_annees, statut)
             VALUES
                (:matricule_chauffeur, :nom, :prenom, :numero_cni, :numero_permis,
                 :categorie_permis, :date_expiration_permis, :telephone, :anciennete_annees, :statut)"
        );

        return $requete->execute([
            ':matricule_chauffeur' => $donnees['matricule_chauffeur'],
            ':nom' => $donnees['nom'],
            ':prenom' => $donnees['prenom'],
            ':numero_cni' => $donnees['numero_cni'],
            ':numero_permis' => $donnees['numero_permis'],
            ':categorie_permis' => $donnees['categorie_permis'],
            ':date_expiration_permis' => $donnees['date_expiration_permis'],
            ':telephone' => $donnees['telephone'],
            ':anciennete_annees' => $donnees['anciennete_annees'] ?? 0,
            ':statut' => $donnees['statut'] ?? 'disponible',
        ]);
    }

    /**
     * mettreAJourStatut($idChauffeur, $nouveauStatut)
     * Change le statut d'un chauffeur (ex : passage de "disponible" a "en_mission").
     */
    public function mettreAJourStatut($idChauffeur, $nouveauStatut)
    {
        $requete = $this->pdo->prepare(
            "UPDATE chauffeurs SET statut = :statut WHERE id_chauffeur = :id"
        );
        return $requete->execute([':statut' => $nouveauStatut, ':id' => $idChauffeur]);
    }

    /**
     * supprimer($idChauffeur)
     * Retire un chauffeur du systeme (reserve a l'admin).
     */
    public function supprimer($idChauffeur)
    {
        $requete = $this->pdo->prepare("DELETE FROM chauffeurs WHERE id_chauffeur = :id");
        return $requete->execute([':id' => $idChauffeur]);
    }
}
