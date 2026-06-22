<?php
/**
 * ============================================================================
 * Fichier : models/Alerte.php
 * Role    : Operations en base de donnees liees aux alertes operationnelles
 *           (carburant bas, surcharge, permis expire, anomalie...).
 * ============================================================================
 */

class Alerte
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * listerNonLues($idSite = null)
     * Renvoie les alertes pas encore consultees, triees par gravite puis
     * par date (les plus critiques et les plus recentes en premier).
     */
    public function listerNonLues($idSite = null)
    {
        $sql = "SELECT a.*, c.immatriculation, ch.nom AS nom_chauffeur, ch.prenom AS prenom_chauffeur, s.nom_site
                FROM alertes a
                LEFT JOIN camions c ON a.id_camion = c.id_camion
                LEFT JOIN chauffeurs ch ON a.id_chauffeur = ch.id_chauffeur
                INNER JOIN sites s ON a.id_site = s.id_site
                WHERE a.est_lue = FALSE";

        $parametres = [];
        if ($idSite !== null) {
            $sql .= " AND a.id_site = :id_site";
            $parametres[':id_site'] = $idSite;
        }

        // FIELD() permet un tri personnalise : critique d'abord, puis avertissement, puis info
        $sql .= " ORDER BY FIELD(a.niveau_gravite, 'critique', 'avertissement', 'info'), a.date_creation DESC";

        $requete = $this->pdo->prepare($sql);
        $requete->execute($parametres);
        return $requete->fetchAll();
    }

    /**
     * creer($donnees)
     * Enregistre une nouvelle alerte (generee automatiquement par la
     * logique metier, ex : carburant sous 30%, ou manuellement par un chef de site).
     */
    public function creer($donnees)
    {
        $requete = $this->pdo->prepare(
            "INSERT INTO alertes (id_site, id_camion, id_chauffeur, type_alerte, niveau_gravite, message)
             VALUES (:id_site, :id_camion, :id_chauffeur, :type_alerte, :niveau_gravite, :message)"
        );
        return $requete->execute([
            ':id_site' => $donnees['id_site'],
            ':id_camion' => $donnees['id_camion'] ?? null,
            ':id_chauffeur' => $donnees['id_chauffeur'] ?? null,
            ':type_alerte' => $donnees['type_alerte'],
            ':niveau_gravite' => $donnees['niveau_gravite'] ?? 'avertissement',
            ':message' => $donnees['message'],
        ]);
    }

    /**
     * marquerCommeLue($idAlerte)
     * Marque une alerte comme traitee/vue par l'utilisateur.
     */
    public function marquerCommeLue($idAlerte)
    {
        $requete = $this->pdo->prepare("UPDATE alertes SET est_lue = TRUE WHERE id_alerte = :id");
        return $requete->execute([':id' => $idAlerte]);
    }

    /**
     * compterNonLues($idSite = null)
     * Renvoie le nombre d'alertes non lues, utilise pour le badge de
     * notification affiche dans la barre de navigation.
     */
    public function compterNonLues($idSite = null)
    {
        $sql = "SELECT COUNT(*) AS total FROM alertes WHERE est_lue = FALSE";
        $parametres = [];
        if ($idSite !== null) {
            $sql .= " AND id_site = :id_site";
            $parametres[':id_site'] = $idSite;
        }
        $requete = $this->pdo->prepare($sql);
        $requete->execute($parametres);
        return (int) $requete->fetch()['total'];
    }
}
