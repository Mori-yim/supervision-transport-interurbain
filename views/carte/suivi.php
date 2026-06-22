<?php
/**
 * ============================================================================
 * Fichier : views/carte/suivi.php
 * Role    : Affiche la carte Leaflet avec les positions des camions en
 *           mission et des sites logistiques. Les donnees sont injectees
 *           en JSON dans le HTML pour etre lues par carte.js cote client.
 * ============================================================================
 */
require __DIR__ . '/../partials/entete.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<!-- Bibliotheque Leaflet : carte interactive open-source basee sur OpenStreetMap -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<main class="contenu-principal">
    <header class="barre-superieure">
        <div>
            <h1>Suivi GPS temps reel</h1>
            <p class="fil-ariane">Pilotage &gt; Suivi GPS</p>
        </div>
        <div style="display:flex; align-items:center; gap:8px; font-size:13px; color:var(--vert-securite); font-weight:600;">
            <span class="point-direct" style="background-color:var(--vert-securite);"></span>
            Mise a jour automatique
        </div>
    </header>

    <div class="zone-page">

        <div class="bandeau-page bandeau-carte">
            <div class="bandeau-page-contenu">
                <div class="bandeau-page-eyebrow"><?= count($dernieresPositions) ?> camion(s) actuellement en route</div>
                <h1>La position exacte de chaque chauffeur, en direct</h1>
                <p>Suivez vos camions en mission sur la carte et accedez aux informations du chauffeur en un clic.</p>
            </div>
        </div>

        <div id="carte-leaflet"></div>

    </div>
</main>

<!-- Bibliotheque JavaScript Leaflet -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    /**
     * Les donnees de positions et de sites sont generees cote PHP puis
     * injectees ici en JSON. Le script carte.js (charge dans pied.php)
     * les recupere via ces variables globales pour construire la carte.
     */
    window.donneesPositionsInitiales = <?= json_encode($dernieresPositions, JSON_UNESCAPED_UNICODE) ?>;
    window.donneesSites = <?= json_encode($tousLesSites, JSON_UNESCAPED_UNICODE) ?>;
    window.urlBaseApplication = '<?= URL_BASE ?>';
</script>

<?php require __DIR__ . '/../partials/pied.php'; ?>
<!-- Script specifique a la carte, charge apres le script general -->
<script src="<?= URL_BASE ?>/public/js/carte.js"></script>
