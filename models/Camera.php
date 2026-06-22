<?php
/**
 * ============================================================================
 * Fichier : models/Camera.php
 * Role    : Operations en base de donnees liees aux cameras de surveillance.
 *           Dans cette version, le flux video est simule par une image
 *           d'apercu (les vraies cameras IP seraient integrees plus tard
 *           via un protocole comme RTSP/HLS).
 * ============================================================================
 */

class Camera
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * listerParSite($idSite)
     * Renvoie toutes les cameras installees sur un site donne.
     */
    public function listerParSite($idSite)
    {
        $requete = $this->pdo->prepare(
            "SELECT * FROM cameras WHERE id_site = :id_site ORDER BY nom_camera ASC"
        );
        $requete->execute([':id_site' => $idSite]);
        return $requete->fetchAll();
    }

    /**
     * listerToutes()
     * Renvoie toutes les cameras de tous les sites, avec le nom du site
     * (utilise pour la vue de supervision globale de l'admin).
     */
    public function listerToutes()
    {
        $requete = $this->pdo->query(
            "SELECT cam.*, s.nom_site
             FROM cameras cam
             INNER JOIN sites s ON cam.id_site = s.id_site
             ORDER BY s.nom_site ASC, cam.nom_camera ASC"
        );
        return $requete->fetchAll();
    }

    /**
     * compterParStatut()
     * Renvoie le nombre de cameras en ligne / hors ligne / en maintenance,
     * utilise pour l'indicateur de sante du systeme de videosurveillance.
     */
    public function compterParStatut()
    {
        $requete = $this->pdo->query(
            "SELECT statut, COUNT(*) AS total FROM cameras GROUP BY statut"
        );
        $resultats = ['en_ligne' => 0, 'hors_ligne' => 0, 'maintenance' => 0];
        foreach ($requete->fetchAll() as $ligne) {
            $resultats[$ligne['statut']] = (int) $ligne['total'];
        }
        return $resultats;
    }
}
