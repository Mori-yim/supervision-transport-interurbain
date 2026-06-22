<?php
/**
 * ============================================================================
 * Fichier : models/Site.php
 * Role    : Operations en base de donnees liees aux sites logistiques
 *           (carrieres, depots de ciment, stations de carburant...).
 * ============================================================================
 */

class Site
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * listerTous()
     * Renvoie tous les sites enregistres, utilise notamment pour remplir
     * les listes deroulantes des formulaires et la carte globale (vue admin).
     */
    public function listerTous()
    {
        $requete = $this->pdo->query("SELECT * FROM sites ORDER BY nom_site ASC");
        return $requete->fetchAll();
    }

    /**
     * trouverParId($idSite)
     * Recupere les informations completes d'un site.
     */
    public function trouverParId($idSite)
    {
        $requete = $this->pdo->prepare("SELECT * FROM sites WHERE id_site = :id LIMIT 1");
        $requete->execute([':id' => $idSite]);
        return $requete->fetch();
    }

    /**
     * compterCamionsParSite($idSite)
     * Renvoie le nombre de camions actuellement rattaches a un site.
     * Sert a verifier qu'on ne depasse pas la capacite_max_camions.
     */
    public function compterCamionsParSite($idSite)
    {
        $requete = $this->pdo->prepare(
            "SELECT COUNT(*) AS total FROM camions WHERE id_site_rattachement = :id"
        );
        $requete->execute([':id' => $idSite]);
        return (int) $requete->fetch()['total'];
    }

    /**
     * creer($donnees)
     * Ajoute un nouveau site logistique (action reservee a l'administrateur).
     */
    public function creer($donnees)
    {
        $requete = $this->pdo->prepare(
            "INSERT INTO sites (nom_site, ville, adresse, latitude, longitude, type_site, capacite_max_camions)
             VALUES (:nom_site, :ville, :adresse, :latitude, :longitude, :type_site, :capacite_max_camions)"
        );

        return $requete->execute([
            ':nom_site' => $donnees['nom_site'],
            ':ville' => $donnees['ville'],
            ':adresse' => $donnees['adresse'],
            ':latitude' => $donnees['latitude'],
            ':longitude' => $donnees['longitude'],
            ':type_site' => $donnees['type_site'],
            ':capacite_max_camions' => $donnees['capacite_max_camions'] ?? 50,
        ]);
    }
}
