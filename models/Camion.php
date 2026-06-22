<?php
/**
 * ============================================================================
 * Fichier : models/Camion.php
 * Role    : Operations en base de donnees liees a la flotte de camions
 *           (fiche technique, niveau de carburant, statut operationnel).
 * ============================================================================
 */

class Camion
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * listerTous($idSite = null)
     * Renvoie tous les camions, ou uniquement ceux d'un site precis si
     * $idSite est fourni. Cette logique permet de reutiliser la meme
     * methode pour l'admin (vue globale) et le chef de site (vue filtree).
     */
    public function listerTous($idSite = null)
    {
        $sql = "SELECT c.*, s.nom_site
                FROM camions c
                INNER JOIN sites s ON c.id_site_rattachement = s.id_site";

        // Construction dynamique de la requete selon le filtre demande
        if ($idSite !== null) {
            $sql .= " WHERE c.id_site_rattachement = :id_site";
            $requete = $this->pdo->prepare($sql . " ORDER BY c.immatriculation ASC");
            $requete->execute([':id_site' => $idSite]);
        } else {
            $requete = $this->pdo->query($sql . " ORDER BY c.immatriculation ASC");
        }

        return $requete->fetchAll();
    }

    /**
     * trouverParId($idCamion)
     * Recupere la fiche complete d'un camion (utilise pour la page de detail).
     */
    public function trouverParId($idCamion)
    {
        $requete = $this->pdo->prepare(
            "SELECT c.*, s.nom_site, s.ville
             FROM camions c
             INNER JOIN sites s ON c.id_site_rattachement = s.id_site
             WHERE c.id_camion = :id LIMIT 1"
        );
        $requete->execute([':id' => $idCamion]);
        return $requete->fetch();
    }

    /**
     * compterParStatut($idSite = null)
     * Renvoie un tableau associatif [statut => nombre] utile pour les
     * cartes statistiques du tableau de bord (ex : "5 camions en route").
     */
    public function compterParStatut($idSite = null)
    {
        $sql = "SELECT statut, COUNT(*) AS total FROM camions";
        $parametres = [];

        if ($idSite !== null) {
            $sql .= " WHERE id_site_rattachement = :id_site";
            $parametres[':id_site'] = $idSite;
        }
        $sql .= " GROUP BY statut";

        $requete = $this->pdo->prepare($sql);
        $requete->execute($parametres);

        // On transforme le resultat en tableau simple [statut => total]
        $resultats = [];
        foreach ($requete->fetchAll() as $ligne) {
            $resultats[$ligne['statut']] = (int) $ligne['total'];
        }
        return $resultats;
    }

    /**
     * listerCarburantBas($seuil = 30)
     * Renvoie les camions dont le niveau de carburant est sous le seuil
     * donne (par defaut 30%). Utilise pour generer des alertes visuelles.
     */
    public function listerCarburantBas($seuil = 30)
    {
        $requete = $this->pdo->prepare(
            "SELECT c.*, s.nom_site
             FROM camions c
             INNER JOIN sites s ON c.id_site_rattachement = s.id_site
             WHERE c.niveau_carburant_pourcentage < :seuil
             ORDER BY c.niveau_carburant_pourcentage ASC"
        );
        $requete->execute([':seuil' => $seuil]);
        return $requete->fetchAll();
    }

    /**
     * creer($donnees)
     * Ajoute un nouveau camion a la flotte (action reservee admin/chef de site).
     */
    public function creer($donnees)
    {
        $requete = $this->pdo->prepare(
            "INSERT INTO camions
                (immatriculation, marque, modele, type_marchandise, tonnage_max,
                 capacite_reservoir_litres, niveau_carburant_pourcentage,
                 id_site_rattachement, annee_mise_en_service, statut)
             VALUES
                (:immatriculation, :marque, :modele, :type_marchandise, :tonnage_max,
                 :capacite_reservoir_litres, :niveau_carburant_pourcentage,
                 :id_site_rattachement, :annee_mise_en_service, :statut)"
        );

        return $requete->execute([
            ':immatriculation' => $donnees['immatriculation'],
            ':marque' => $donnees['marque'],
            ':modele' => $donnees['modele'],
            ':type_marchandise' => $donnees['type_marchandise'],
            ':tonnage_max' => $donnees['tonnage_max'],
            ':capacite_reservoir_litres' => $donnees['capacite_reservoir_litres'],
            ':niveau_carburant_pourcentage' => $donnees['niveau_carburant_pourcentage'] ?? 100,
            ':id_site_rattachement' => $donnees['id_site_rattachement'],
            ':annee_mise_en_service' => $donnees['annee_mise_en_service'],
            ':statut' => $donnees['statut'] ?? 'disponible',
        ]);
    }

    /**
     * mettreAJourStatut($idCamion, $nouveauStatut)
     * Change le statut operationnel d'un camion (ex : passage en maintenance).
     */
    public function mettreAJourStatut($idCamion, $nouveauStatut)
    {
        $requete = $this->pdo->prepare(
            "UPDATE camions SET statut = :statut WHERE id_camion = :id"
        );
        return $requete->execute([':statut' => $nouveauStatut, ':id' => $idCamion]);
    }

    /**
     * mettreAJourNiveauCarburant($idCamion, $nouveauNiveau)
     * Met a jour le pourcentage de carburant d'un camion, par exemple
     * apres un ravitaillement ou un releve lors d'un mouvement.
     */
    public function mettreAJourNiveauCarburant($idCamion, $nouveauNiveau)
    {
        $requete = $this->pdo->prepare(
            "UPDATE camions SET niveau_carburant_pourcentage = :niveau WHERE id_camion = :id"
        );
        return $requete->execute([':niveau' => $nouveauNiveau, ':id' => $idCamion]);
    }

    /**
     * supprimer($idCamion)
     * Retire un camion de la flotte (suppression definitive, reservee admin).
     */
    public function supprimer($idCamion)
    {
        $requete = $this->pdo->prepare("DELETE FROM camions WHERE id_camion = :id");
        return $requete->execute([':id' => $idCamion]);
    }
}
