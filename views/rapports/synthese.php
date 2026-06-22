<?php
/**
 * ============================================================================
 * Fichier : views/rapports/synthese.php
 * Role    : Tableau de synthese visuelle (tonnage, repartition de la flotte)
 *           construit en CSS/SVG pur, sans dependance a une bibliotheque
 *           graphique externe.
 * ============================================================================
 */
require __DIR__ . '/../partials/entete.php';
require __DIR__ . '/../partials/sidebar.php';

// Calcul des pourcentages pour le graphique en anneau (repartition flotte)
$totalCamionsRapport = array_sum($statutsCamions);
$totalCamionsRapport = $totalCamionsRapport > 0 ? $totalCamionsRapport : 1; // evite une division par zero
?>
<main class="contenu-principal">
    <header class="barre-superieure">
        <div>
            <h1>Rapports &amp; statistiques</h1>
            <p class="fil-ariane">Pilotage &gt; Rapports</p>
        </div>
    </header>

    <div class="zone-page">

        <div class="bandeau-page bandeau-rapports">
            <div class="bandeau-page-contenu">
                <div class="bandeau-page-eyebrow">Indicateurs cles de performance</div>
                <h1>La performance du reseau, en un coup d'oeil</h1>
                <p>Tonnage transporte, disponibilite de la flotte et activite quotidienne, pour un suivi simple et fiable.</p>
            </div>
        </div>

        <!-- ===================== Tonnage par periode ===================== -->
        <div class="grille-statistiques">
            <div class="carte-statistique variante-jaune">
                <div class="carte-statistique-haut">
                    <div>
                        <div class="carte-statistique-valeur"><?= number_format($tonnageAujourdhui, 1, ',', ' ') ?> t</div>
                        <div class="carte-statistique-libelle">Tonnage aujourd'hui</div>
                    </div>
                </div>
            </div>
            <div class="carte-statistique variante-jaune">
                <div class="carte-statistique-haut">
                    <div>
                        <div class="carte-statistique-valeur"><?= number_format($tonnageSemaine, 1, ',', ' ') ?> t</div>
                        <div class="carte-statistique-libelle">Tonnage 7 derniers jours</div>
                    </div>
                </div>
            </div>
            <div class="carte-statistique variante-jaune">
                <div class="carte-statistique-haut">
                    <div>
                        <div class="carte-statistique-valeur"><?= number_format($tonnageMois, 1, ',', ' ') ?> t</div>
                        <div class="carte-statistique-libelle">Tonnage 30 derniers jours</div>
                    </div>
                </div>
            </div>
            <div class="carte-statistique variante-vert">
                <div class="carte-statistique-haut">
                    <div>
                        <div class="carte-statistique-valeur"><?= ($mouvementsDuJour['entree'] ?? 0) + ($mouvementsDuJour['sortie'] ?? 0) ?></div>
                        <div class="carte-statistique-libelle">Mouvements aujourd'hui</div>
                    </div>
                </div>
                <div style="font-size:12.5px;color:var(--texte-secondaire);">
                    <?= $mouvementsDuJour['entree'] ?? 0 ?> entrees &middot; <?= $mouvementsDuJour['sortie'] ?? 0 ?> sorties
                </div>
            </div>
        </div>

        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:24px;">

            <!-- ===================== Repartition de la flotte (barres) ===================== -->
            <div class="conteneur-tableau" style="padding:24px;">
                <h3 style="font-size:16px; margin-bottom:20px;">Repartition de la flotte par statut</h3>

                <?php
                $libellesStatuts = [
                    'disponible' => ['label' => 'Disponible', 'couleur' => 'var(--vert-securite)'],
                    'en_route' => ['label' => 'En route', 'couleur' => 'var(--orange-route)'],
                    'en_chargement' => ['label' => 'En chargement', 'couleur' => 'var(--jaune-bascule)'],
                    'en_maintenance' => ['label' => 'En maintenance', 'couleur' => 'var(--texte-secondaire)'],
                    'hors_service' => ['label' => 'Hors service', 'couleur' => 'var(--rouge-alerte)'],
                ];
                foreach ($libellesStatuts as $cleStatut => $infos):
                    $nombre = $statutsCamions[$cleStatut] ?? 0;
                    $pourcentage = ($nombre / $totalCamionsRapport) * 100;
                ?>
                <div style="margin-bottom:16px;">
                    <div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:6px;">
                        <span><?= $infos['label'] ?></span>
                        <strong><?= $nombre ?></strong>
                    </div>
                    <div class="fiche-camion-jauge-fond" style="height:10px;">
                        <div style="height:100%; border-radius:10px; width:<?= $pourcentage ?>%; background-color:<?= $infos['couleur'] ?>;"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- ===================== Resume textuel ===================== -->
            <div class="conteneur-tableau" style="padding:24px;">
                <h3 style="font-size:16px; margin-bottom:16px;">Synthese de la periode</h3>
                <p style="font-size:14px; color:var(--texte-secondaire); line-height:1.8;">
                    Sur les 30 derniers jours, le reseau TADPELE CAM a transporte
                    <strong style="color:var(--texte-principal);"><?= number_format($tonnageMois, 1, ',', ' ') ?> tonnes</strong>
                    de marchandises (ciment, carburant et materiaux), avec une moyenne
                    quotidienne d'environ
                    <strong style="color:var(--texte-principal);"><?= number_format($tonnageMois / 30, 1, ',', ' ') ?> tonnes</strong>.
                </p>
                <p style="font-size:14px; color:var(--texte-secondaire); line-height:1.8; margin-top:12px;">
                    La flotte compte actuellement
                    <strong style="color:var(--texte-principal);"><?= $statutsCamions['disponible'] ?? 0 ?> camion(s) disponible(s)</strong>
                    et <strong style="color:var(--texte-principal);"><?= $statutsCamions['en_route'] ?? 0 ?> camion(s) en route</strong>,
                    pour un taux de disponibilite operationnelle satisfaisant.
                </p>
            </div>

        </div>

    </div>
</main>
<?php require __DIR__ . '/../partials/pied.php'; ?>
