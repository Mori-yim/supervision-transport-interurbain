<?php
/**
 * ============================================================================
 * Fichier : views/sites/liste.php
 * Role    : Vue d'ensemble de tous les sites logistiques du reseau.
 * ============================================================================
 */
require __DIR__ . '/../partials/entete.php';
require __DIR__ . '/../partials/sidebar.php';

// Icones associees a chaque type de site, pour une lecture visuelle rapide
$iconesParType = [
    'carriere' => '⛰️',
    'depot_ciment' => '🏭',
    'station_carburant' => '⛽',
    'usine' => '🏗️',
    'autre' => '📍',
];
?>
<main class="contenu-principal">
    <header class="barre-superieure">
        <div>
            <h1>Sites logistiques</h1>
            <p class="fil-ariane">Administration &gt; Sites</p>
        </div>
        <a href="index.php?page=site_ajouter" class="bouton bouton-orange">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            Ajouter un site
        </a>
    </header>

    <div class="zone-page">

        <div class="bandeau-page bandeau-sites">
            <div class="bandeau-page-contenu">
                <div class="bandeau-page-eyebrow"><?= count($listeSites) ?> site(s) actif(s)</div>
                <h1>Le reseau TADPELE CAM, site par site</h1>
                <p>Carrieres, depots de ciment et stations de carburant, structures et suivis depuis un seul tableau de bord.</p>
            </div>
        </div>

        <?php if (isset($_GET['ajout']) && $_GET['ajout'] === 'succes'): ?>
            <div style="background:var(--vert-securite-fond); color:var(--vert-securite); padding:14px 20px; border-radius:10px; margin-bottom:22px; font-size:14px; font-weight:600;">
                ✓ Le site a ete ajoute avec succes.
            </div>
        <?php endif; ?>

        <div class="grille-camions">
            <?php foreach ($listeSites as $site): ?>
            <div class="fiche-camion">
                <div class="fiche-camion-image" style="background:linear-gradient(135deg, var(--bleu-nuit) 0%, var(--bleu-panneau-clair) 100%); font-size:42px;">
                    <?= $iconesParType[$site['type_site']] ?? '📍' ?>
                </div>
                <div class="fiche-camion-corps">
                    <div class="fiche-camion-immat"><?= nettoyerChaine($site['nom_site']) ?></div>
                    <div class="fiche-camion-type"><?= nettoyerChaine($site['ville']) ?> &middot; <?= ucfirst(str_replace('_', ' ', $site['type_site'])) ?></div>

                    <div class="fiche-camion-ligne-pointillee"></div>

                    <div style="display:flex; justify-content:space-between; font-size:13px; color:var(--texte-secondaire);">
                        <span>Camions rattaches</span>
                        <strong style="color:var(--texte-principal);"><?= $site['nombre_camions'] ?> / <?= $site['capacite_max_camions'] ?></strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:13px; color:var(--texte-secondaire); margin-top:4px;">
                        <span>Statut</span>
                        <strong style="color:var(--vert-securite);"><?= ucfirst($site['statut']) ?></strong>
                    </div>
                    <div class="fiche-camion-jauge-fond" style="margin-top:12px;">
                        <div class="fiche-camion-jauge-remplissage" style="width:<?= min(100, ($site['nombre_camions'] / max($site['capacite_max_camions'], 1)) * 100) ?>%;"></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</main>
<?php require __DIR__ . '/../partials/pied.php'; ?>
