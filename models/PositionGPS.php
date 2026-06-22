<?php
/**
 * ============================================================================
 * Fichier : models/PositionGPS.php
 * Role    : Operations en base de donnees liees au suivi GPS des camions
 *           en mission, utilise pour alimenter la carte Leaflet en temps reel.
 * ============================================================================
 */

class PositionGPS
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * enregistrerPosition($donnees)
     * Ajoute un nouveau point GPS dans l'historique d'un camion en mission.
     * En production, cette methode serait appelee automatiquement par un
     * boitier GPS embarque toutes les X secondes/minutes.
     */
    public function enregistrerPosition($donnees)
    {
        $requete = $this->pdo->prepare(
            "INSERT INTO positions_gps (id_camion, id_chauffeur, latitude, longitude, vitesse_kmh)
             VALUES (:id_camion, :id_chauffeur, :latitude, :longitude, :vitesse_kmh)"
        );
        return $requete->execute([
            ':id_camion' => $donnees['id_camion'],
            ':id_chauffeur' => $donnees['id_chauffeur'],
            ':latitude' => $donnees['latitude'],
            ':longitude' => $donnees['longitude'],
            ':vitesse_kmh' => $donnees['vitesse_kmh'] ?? 0,
        ]);
    }

    /**
     * obtenirDernieresPositions()
     * Renvoie la derniere position connue de CHAQUE camion actuellement en
     * route, avec les infos chauffeur. C'est cette methode qui alimente
     * les marqueurs affiches sur la carte Leaflet du tableau de bord.
     *
     * Astuce SQL : on utilise une sous-requete pour ne recuperer que le
     * dernier point GPS (MAX date_heure_position) de chaque camion.
     */
    public function obtenirDernieresPositions()
    {
        $requete = $this->pdo->query(
            "SELECT p.*, c.immatriculation, c.type_marchandise, c.statut AS statut_camion,
                    ch.nom AS nom_chauffeur, ch.prenom AS prenom_chauffeur, ch.telephone AS telephone_chauffeur
             FROM positions_gps p
             INNER JOIN camions c ON p.id_camion = c.id_camion
             INNER JOIN chauffeurs ch ON p.id_chauffeur = ch.id_chauffeur
             INNER JOIN (
                 SELECT id_camion, MAX(date_heure_position) AS derniere_date
                 FROM positions_gps
                 GROUP BY id_camion
             ) dernieres ON p.id_camion = dernieres.id_camion
                        AND p.date_heure_position = dernieres.derniere_date
             WHERE c.statut = 'en_route'"
        );
        return $requete->fetchAll();
    }

    /**
     * obtenirTrajetCamion($idCamion, $limite = 100)
     * Renvoie l'historique des positions d'un camion specifique, pour
     * tracer son trajet complet sur la carte (ligne de parcours).
     */
    public function obtenirTrajetCamion($idCamion, $limite = 100)
    {
        $requete = $this->pdo->prepare(
            "SELECT * FROM positions_gps
             WHERE id_camion = :id_camion
             ORDER BY date_heure_position DESC
             LIMIT :limite"
        );
        $requete->bindValue(':id_camion', $idCamion, PDO::PARAM_INT);
        $requete->bindValue(':limite', $limite, PDO::PARAM_INT);
        $requete->execute();
        return $requete->fetchAll();
    }
}
