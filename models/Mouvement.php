<?php
/**
 * ============================================================================
 * Fichier : models/Mouvement.php
 * Role    : Coeur metier de TADPELE CAM. Gere chaque entree/sortie de camion
 *           sur un site, avec le releve de la bascule (tonnage) et le
 *           niveau de carburant constate.
 * ============================================================================
 */

class Mouvement
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * enregistrer($donnees)
     * Cree un nouveau mouvement (entree ou sortie). C'est l'action principale
     * realisee par le chef de site a chaque passage de camion au portail.
     *
     * Logique metier : on utilise une transaction PDO pour garantir que
     * l'enregistrement du mouvement ET la mise a jour du statut du camion
     * se font ensemble, ou pas du tout (coherence des donnees).
     */
    public function enregistrer($donnees)
    {
        try {
            // beginTransaction() : on ouvre un bloc de requetes "tout ou rien"
            $this->pdo->beginTransaction();

            $requete = $this->pdo->prepare(
                "INSERT INTO mouvements
                    (id_camion, id_chauffeur, id_site, type_mouvement, tonnage_bascule,
                     niveau_carburant_releve, destination, observation, enregistre_par)
                 VALUES
                    (:id_camion, :id_chauffeur, :id_site, :type_mouvement, :tonnage_bascule,
                     :niveau_carburant_releve, :destination, :observation, :enregistre_par)"
            );

            $requete->execute([
                ':id_camion' => $donnees['id_camion'],
                ':id_chauffeur' => $donnees['id_chauffeur'],
                ':id_site' => $donnees['id_site'],
                ':type_mouvement' => $donnees['type_mouvement'],
                ':tonnage_bascule' => $donnees['tonnage_bascule'] ?? null,
                ':niveau_carburant_releve' => $donnees['niveau_carburant_releve'] ?? null,
                ':destination' => $donnees['destination'] ?? null,
                ':observation' => $donnees['observation'] ?? null,
                ':enregistre_par' => $donnees['enregistre_par'],
            ]);

            // Mise a jour automatique du statut du camion selon le mouvement :
            // une sortie place le camion "en_route", une entree le remet "disponible"
            $nouveauStatutCamion = ($donnees['type_mouvement'] === 'sortie') ? 'en_route' : 'disponible';
            $requeteStatutCamion = $this->pdo->prepare(
                "UPDATE camions SET statut = :statut WHERE id_camion = :id"
            );
            $requeteStatutCamion->execute([
                ':statut' => $nouveauStatutCamion,
                ':id' => $donnees['id_camion'],
            ]);

            // Si un niveau de carburant a ete releve, on met aussi a jour la fiche camion
            if (!empty($donnees['niveau_carburant_releve'])) {
                $requeteCarburant = $this->pdo->prepare(
                    "UPDATE camions SET niveau_carburant_pourcentage = :niveau WHERE id_camion = :id"
                );
                $requeteCarburant->execute([
                    ':niveau' => $donnees['niveau_carburant_releve'],
                    ':id' => $donnees['id_camion'],
                ]);
            }

            // Mise a jour du statut du chauffeur en miroir de celui du camion
            $nouveauStatutChauffeur = ($donnees['type_mouvement'] === 'sortie') ? 'en_mission' : 'disponible';
            $requeteStatutChauffeur = $this->pdo->prepare(
                "UPDATE chauffeurs SET statut = :statut WHERE id_chauffeur = :id"
            );
            $requeteStatutChauffeur->execute([
                ':statut' => $nouveauStatutChauffeur,
                ':id' => $donnees['id_chauffeur'],
            ]);

            // Toutes les requetes ont reussi : on valide definitivement les changements
            $this->pdo->commit();
            return true;
        } catch (Exception $erreur) {
            // En cas de probleme a n'importe quelle etape, on annule TOUT
            // (aucune donnee partielle ou incoherente n'est conservee)
            $this->pdo->rollBack();
            error_log('Erreur enregistrement mouvement : ' . $erreur->getMessage());
            return false;
        }
    }

    /**
     * listerRecents($idSite = null, $limite = 50)
     * Renvoie l'historique des derniers mouvements, avec toutes les
     * informations jointes (camion, chauffeur, site) pour l'affichage.
     */
    public function listerRecents($idSite = null, $limite = 50)
    {
        $sql = "SELECT m.*, c.immatriculation, c.type_marchandise,
                       ch.nom AS nom_chauffeur, ch.prenom AS prenom_chauffeur, ch.photo AS photo_chauffeur,
                       s.nom_site, u.nom_complet AS nom_agent
                FROM mouvements m
                INNER JOIN camions c ON m.id_camion = c.id_camion
                INNER JOIN chauffeurs ch ON m.id_chauffeur = ch.id_chauffeur
                INNER JOIN sites s ON m.id_site = s.id_site
                INNER JOIN utilisateurs u ON m.enregistre_par = u.id_utilisateur";

        if ($idSite !== null) {
            $sql .= " WHERE m.id_site = :id_site";
        }
        $sql .= " ORDER BY m.date_heure DESC LIMIT :limite";

        $requete = $this->pdo->prepare($sql);
        if ($idSite !== null) {
            $requete->bindValue(':id_site', $idSite, PDO::PARAM_INT);
        }
        // bindValue avec PDO::PARAM_INT est obligatoire ici car LIMIT
        // n'accepte pas de parametre lie comme une chaine de caracteres
        $requete->bindValue(':limite', $limite, PDO::PARAM_INT);
        $requete->execute();

        return $requete->fetchAll();
    }

    /**
     * compterMouvementsDuJour($idSite = null)
     * Renvoie le nombre d'entrees et de sorties enregistrees aujourd'hui,
     * utilise pour les indicateurs du tableau de bord.
     */
    public function compterMouvementsDuJour($idSite = null)
    {
        $sql = "SELECT type_mouvement, COUNT(*) AS total
                FROM mouvements
                WHERE DATE(date_heure) = CURDATE()";
        $parametres = [];

        if ($idSite !== null) {
            $sql .= " AND id_site = :id_site";
            $parametres[':id_site'] = $idSite;
        }
        $sql .= " GROUP BY type_mouvement";

        $requete = $this->pdo->prepare($sql);
        $requete->execute($parametres);

        $resultats = ['entree' => 0, 'sortie' => 0];
        foreach ($requete->fetchAll() as $ligne) {
            $resultats[$ligne['type_mouvement']] = (int) $ligne['total'];
        }
        return $resultats;
    }

    /**
     * calculerTonnageTotalPeriode($dateDebut, $dateFin, $idSite = null)
     * Calcule le tonnage total transporte sur une periode donnee.
     * Indicateur cle pour les partenaires (suivi de la production/livraison).
     */
    public function calculerTonnageTotalPeriode($dateDebut, $dateFin, $idSite = null)
    {
        $sql = "SELECT COALESCE(SUM(tonnage_bascule), 0) AS tonnage_total
                FROM mouvements
                WHERE date_heure BETWEEN :date_debut AND :date_fin
                AND tonnage_bascule IS NOT NULL";
        $parametres = [':date_debut' => $dateDebut, ':date_fin' => $dateFin];

        if ($idSite !== null) {
            $sql .= " AND id_site = :id_site";
            $parametres[':id_site'] = $idSite;
        }

        $requete = $this->pdo->prepare($sql);
        $requete->execute($parametres);
        return (float) $requete->fetch()['tonnage_total'];
    }

    /**
     * listerHistoriqueParCamion($idCamion)
     * Renvoie tout l'historique de mouvements d'un camion specifique
     * (utile pour la page de detail/tracabilite d'un camion).
     */
    public function listerHistoriqueParCamion($idCamion)
    {
        $requete = $this->pdo->prepare(
            "SELECT m.*, ch.nom AS nom_chauffeur, ch.prenom AS prenom_chauffeur, s.nom_site
             FROM mouvements m
             INNER JOIN chauffeurs ch ON m.id_chauffeur = ch.id_chauffeur
             INNER JOIN sites s ON m.id_site = s.id_site
             WHERE m.id_camion = :id_camion
             ORDER BY m.date_heure DESC"
        );
        $requete->execute([':id_camion' => $idCamion]);
        return $requete->fetchAll();
    }
}
