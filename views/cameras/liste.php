<?php
/**
 * ============================================================================
 * Fichier : views/cameras/liste.php
 * Role    : Mur d'images type "salle de controle" affichant l'apercu de
 *           chaque camera installee sur les sites.
 * ============================================================================
 */
require __DIR__ . '/../partials/entete.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<main class="contenu-principal">
    <header class="barre-superieure">
        <div>
            <h1>Videosurveillance</h1>
            <p class="fil-ariane">Operations &gt; Videosurveillance</p>
        </div>
    </header>

    <div class="zone-page">

        <div class="bandeau-page bandeau-cameras">
            <div class="bandeau-page-contenu">
                <div class="bandeau-page-eyebrow"><?= $statutsCameras['en_ligne'] ?? 0 ?> camera(s) en ligne sur <?= array_sum($statutsCameras) ?></div>
                <h1>Vos sites, sous surveillance permanente</h1>
                <p>Apercu en direct de chaque point strategique : entrees, zones de pesee, aires de chargement.</p>
            </div>
        </div>

        <?php if (empty($listeCameras)): ?>
            <div class="etat-vide">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                <h3>Aucune camera installee</h3>
                <p>Aucune camera n'est encore enregistree sur ce site.</p>
            </div>
        <?php else: ?>
        <div class="grille-cameras">
            <?php foreach ($listeCameras as $camera): ?>
            <div class="fiche-camera">
                <div class="fiche-camera-flux <?= $camera['statut'] !== 'en_ligne' ? 'camera-hors-ligne' : '' ?>">
                    <?php if ($camera['statut'] === 'en_ligne'): ?>
                    <div class="fiche-camera-indicateur-direct">
                        <span class="point-direct"></span>
                        <span>DIRECT</span>
                    </div>
                    <?php endif; ?>
                    <div class="fiche-camera-legende">
                        <h4><?= nettoyerChaine($camera['nom_camera']) ?></h4>
                        <p><?= nettoyerChaine($camera['emplacement']) ?></p>
                    </div>
                </div>
                <div class="fiche-camera-pied">
                    <span style="font-size:12px; color:var(--texte-clair-attenue);"><?= nettoyerChaine($camera['nom_site'] ?? '') ?></span>
                    <span class="statut-camera <?= $camera['statut'] === 'en_ligne' ? 'en-ligne' : 'hors-ligne' ?>">
                        <?php if ($camera['statut'] === 'en_ligne'): ?>
                            ● En ligne
                        <?php else: ?>
                            ● <?= ucfirst(str_replace('_', ' ', $camera['statut'])) ?>
                        <?php endif; ?>
                    </span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </div>
</main>
<?php require __DIR__ . '/../partials/pied.php'; ?>
