<?php
/**
 * ============================================================================
 * Fichier : views/camions/liste.php
 * Role    : Affiche la grille de toutes les fiches camions (style bordereau
 *           de bascule), avec jauge de carburant et statut en temps reel.
 * ============================================================================
 */
require __DIR__ . '/../partials/entete.php';
require __DIR__ . '/../partials/sidebar.php';

/**
 * Petite fonction d'aide pour determiner la classe CSS de la jauge de
 * carburant selon le niveau (rouge si critique, jaune si moyen, vert sinon)
 */
if (!function_exists('classeNiveauCarburant')) {
    function classeNiveauCarburant($pourcentage)
    {
        // Cast explicite en float : les colonnes DECIMAL de MySQL arrivent
        // sous forme de chaine via PDO, et PHP 8.1+ refuse de comparer
        // une chaine non numerique avec un nombre (TypeError). Le cast
        // garantit que la comparaison fonctionne quelle que soit la version.
        $pourcentage = (float) $pourcentage;
        if ($pourcentage < 30) return 'niveau-bas';
        if ($pourcentage < 60) return 'niveau-moyen';
        return '';
    }
}
?>
<main class="contenu-principal">
    <header class="barre-superieure">
        <div>
            <h1>Flotte de camions</h1>
            <p class="fil-ariane">Operations &gt; Flotte de camions</p>
        </div>
        <?php if (in_array($_SESSION['role'], ['admin', 'chef_site'], true)): ?>
        <a href="index.php?page=camion_ajouter" class="bouton bouton-orange">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            Ajouter un camion
        </a>
        <?php endif; ?>
    </header>

    <div class="zone-page">

        <div class="bandeau-page bandeau-flotte">
            <div class="bandeau-page-contenu">
                <div class="bandeau-page-eyebrow"><?= count($listeCamions) ?> camion(s) au total</div>
                <h1>Votre flotte, sous controle</h1>
                <p>Tonnage, niveau de carburant et statut operationnel de chaque vehicule, mis a jour a chaque mouvement enregistre.</p>
            </div>
        </div>

        <?php if (isset($_GET['ajout']) && $_GET['ajout'] === 'succes'): ?>
            <div style="background:var(--vert-securite-fond); color:var(--vert-securite); padding:14px 20px; border-radius:10px; margin-bottom:22px; font-size:14px; font-weight:600;">
                ✓ Le camion a ete ajoute avec succes a la flotte.
            </div>
        <?php endif; ?>

        <?php if (empty($listeCamions)): ?>
            <div class="etat-vide">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 16V6a1 1 0 011-1h9v11M3 16h11M14 16h7l-1.5-5H14z"/></svg>
                <h3>Aucun camion enregistre</h3>
                <p>Commencez par ajouter le premier camion de la flotte.</p>
            </div>
        <?php else: ?>
        <div class="grille-camions">
            <?php foreach ($listeCamions as $camion): ?>
            <div class="fiche-camion">
                <div class="fiche-camion-image marchandise-<?= $camion['type_marchandise'] ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 16V6a1 1 0 011-1h9v11M3 16h11M14 16h7l-1.5-5H14z"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/></svg>
                    <span class="fiche-camion-statut statut-<?= $camion['statut'] ?>"><?= ucfirst(str_replace('_', ' ', $camion['statut'])) ?></span>
                </div>
                <div class="fiche-camion-corps">
                    <div class="fiche-camion-immat">
                        <span><?= nettoyerChaine($camion['immatriculation']) ?></span>
                    </div>
                    <div class="fiche-camion-type"><?= nettoyerChaine($camion['marque'] . ' ' . $camion['modele']) ?> &middot; <?= ucfirst($camion['type_marchandise']) ?></div>

                    <div class="fiche-camion-ligne-pointillee"></div>

                    <div class="fiche-camion-jauge-conteneur">
                        <span class="fiche-camion-jauge-label">Carburant</span>
                        <div class="fiche-camion-jauge-fond">
                            <div class="fiche-camion-jauge-remplissage <?= classeNiveauCarburant($camion['niveau_carburant_pourcentage']) ?>" style="width:<?= (float)$camion['niveau_carburant_pourcentage'] ?>%;"></div>
                        </div>
                        <span class="fiche-camion-jauge-valeur"><?= number_format((float) $camion['niveau_carburant_pourcentage'], 0) ?>%</span>
                    </div>

                    <div style="display:flex; justify-content:space-between; font-size:13px; color:var(--texte-secondaire); margin-top:10px;">
                        <span>Tonnage max</span>
                        <strong style="color:var(--texte-principal);"><?= number_format((float) $camion['tonnage_max'], 1) ?> t</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:13px; color:var(--texte-secondaire); margin-top:4px;">
                        <span>Site</span>
                        <strong style="color:var(--texte-principal);"><?= nettoyerChaine($camion['nom_site']) ?></strong>
                    </div>

                    <div class="fiche-camion-pied">
                        <a href="index.php?page=camion_detail&id=<?= $camion['id_camion'] ?>" class="lien-voir-detail">
                            Voir la fiche complete →
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </div>
</main>
<?php require __DIR__ . '/../partials/pied.php'; ?>
