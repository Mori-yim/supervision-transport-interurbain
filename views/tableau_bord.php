<?php
/**
 * ============================================================================
 * Fichier : views/tableau_bord.php
 * Role    : Affichage du tableau de bord. Recoit toutes ses donnees deja
 *           pretes depuis TableauBordControleur.php (aucune requete SQL ici).
 * ============================================================================
 */
require __DIR__ . '/partials/entete.php';
require __DIR__ . '/partials/sidebar.php';
?>
<main class="contenu-principal">
    <header class="barre-superieure">
        <div>
            <h1>Tableau de bord</h1>
            <p class="fil-ariane"><?= $nomSiteFiltre ? 'Site : ' . nettoyerChaine($nomSiteFiltre) : 'Vue d\'ensemble — tous les sites' ?></p>
        </div>
        <div style="font-size:13px;color:var(--texte-secondaire);">
            <?= ucfirst(date('l d F Y')) ?>
        </div>
    </header>

    <div class="zone-page">

        <div class="bandeau-page bandeau-flotte">
            <div class="bandeau-page-contenu">
                <div class="bandeau-page-eyebrow">Supervision en direct</div>
                <h1>Bonjour, <?= nettoyerChaine(explode(' ', $_SESSION['nom_complet'])[0]) ?> 👋</h1>
                <p>Voici la situation operationnelle de votre reseau de transport a l'instant present.</p>
            </div>
        </div>

        <!-- ===================== Cartes statistiques principales ===================== -->
        <div class="grille-statistiques">
            <div class="carte-statistique">
                <div class="carte-statistique-haut">
                    <div>
                        <div class="carte-statistique-valeur"><?= $totalCamions ?></div>
                        <div class="carte-statistique-libelle">Camions enregistres</div>
                    </div>
                    <div class="carte-statistique-icone">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 16V6a1 1 0 011-1h9v11M3 16h11M14 16h7l-1.5-5H14z"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/></svg>
                    </div>
                </div>
                <div style="font-size:12.5px;color:var(--texte-secondaire);">
                    <?= $statutsCamions['en_route'] ?? 0 ?> en route &middot; <?= $statutsCamions['disponible'] ?? 0 ?> disponibles
                </div>
            </div>

            <div class="carte-statistique variante-vert">
                <div class="carte-statistique-haut">
                    <div>
                        <div class="carte-statistique-valeur"><?= $totalChauffeurs ?></div>
                        <div class="carte-statistique-libelle">Chauffeurs actifs</div>
                    </div>
                    <div class="carte-statistique-icone">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a7 7 0 0114 0v1"/></svg>
                    </div>
                </div>
                <div style="font-size:12.5px;color:var(--texte-secondaire);">Identites verifiees et a jour</div>
            </div>

            <div class="carte-statistique variante-jaune">
                <div class="carte-statistique-haut">
                    <div>
                        <div class="carte-statistique-valeur"><?= number_format($tonnageSemaine, 1, ',', ' ') ?> t</div>
                        <div class="carte-statistique-libelle">Tonnage (7 derniers jours)</div>
                    </div>
                    <div class="carte-statistique-icone">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 17l6-6 4 4 8-8M21 7v6h-6"/></svg>
                    </div>
                </div>
                <div style="font-size:12.5px;color:var(--texte-secondaire);">Releve via le pont-bascule</div>
            </div>

            <div class="carte-statistique variante-rouge">
                <div class="carte-statistique-haut">
                    <div>
                        <div class="carte-statistique-valeur"><?= count($alertesNonLues) ?></div>
                        <div class="carte-statistique-libelle">Alertes a traiter</div>
                    </div>
                    <div class="carte-statistique-icone">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    </div>
                </div>
                <div style="font-size:12.5px;color:var(--texte-secondaire);">
                    <?= count($camionsCarburantBas) ?> camion(s) sous 30% de carburant
                </div>
            </div>
        </div>

        <div style="display:grid; grid-template-columns: 1.6fr 1fr; gap:24px; align-items:start;">

            <!-- ===================== Activite recente ===================== -->
            <div class="conteneur-tableau">
                <div style="padding:20px 22px 4px; display:flex; justify-content:space-between; align-items:center;">
                    <h3 style="font-size:16px;">Activite recente</h3>
                    <a href="index.php?page=mouvements" style="font-size:13px; color:var(--orange-route-fonce); font-weight:600;">Voir tout</a>
                </div>
                <table class="tableau-donnees">
                    <thead>
                        <tr>
                            <th>Mouvement</th>
                            <th>Camion</th>
                            <th>Chauffeur</th>
                            <th>Site</th>
                            <th>Heure</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($derniersMovements)): ?>
                        <tr><td colspan="5" style="text-align:center; color:var(--texte-secondaire); padding:32px;">Aucun mouvement enregistre pour le moment.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($derniersMovements as $mvt): ?>
                        <tr>
                            <td>
                                <span class="puce-mouvement <?= $mvt['type_mouvement'] === 'entree' ? 'puce-entree' : 'puce-sortie' ?>">
                                    <?= $mvt['type_mouvement'] === 'entree' ? '↓ Entree' : '↑ Sortie' ?>
                                </span>
                            </td>
                            <td><strong><?= nettoyerChaine($mvt['immatriculation']) ?></strong></td>
                            <td><?= nettoyerChaine($mvt['prenom_chauffeur'] . ' ' . $mvt['nom_chauffeur']) ?></td>
                            <td><?= nettoyerChaine($mvt['nom_site']) ?></td>
                            <td style="color:var(--texte-secondaire);"><?= date('d/m H:i', strtotime($mvt['date_heure'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- ===================== Alertes et sante systeme ===================== -->
            <div style="display:flex; flex-direction:column; gap:20px;">

                <div class="conteneur-tableau" style="padding:20px 22px;">
                    <h3 style="font-size:16px; margin-bottom:14px;">Alertes prioritaires</h3>
                    <?php if (empty($alertesNonLues)): ?>
                        <p style="font-size:13.5px; color:var(--texte-secondaire);">Aucune alerte en attente. Tout est sous controle.</p>
                    <?php else: ?>
                        <?php foreach (array_slice($alertesNonLues, 0, 5) as $alerte): ?>
                        <div style="padding:10px 0; border-bottom:1px solid var(--bordure-claire);">
                            <span class="etiquette-gravite gravite-<?= $alerte['niveau_gravite'] ?>"><?= ucfirst($alerte['niveau_gravite']) ?></span>
                            <p style="font-size:13.5px; margin-top:6px;"><?= nettoyerChaine($alerte['message']) ?></p>
                            <p style="font-size:11.5px; color:var(--texte-secondaire); margin-top:2px;"><?= nettoyerChaine($alerte['nom_site']) ?> &middot; <?= date('d/m H:i', strtotime($alerte['date_creation'])) ?></p>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="conteneur-tableau" style="padding:20px 22px;">
                    <h3 style="font-size:16px; margin-bottom:14px;">Etat de la videosurveillance</h3>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <span style="font-size:13.5px; color:var(--texte-secondaire);">Cameras en ligne</span>
                        <strong style="color:var(--vert-securite);"><?= $statutsCameras['en_ligne'] ?? 0 ?></strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="font-size:13.5px; color:var(--texte-secondaire);">Cameras hors ligne</span>
                        <strong style="color:var(--rouge-alerte);"><?= $statutsCameras['hors_ligne'] ?? 0 ?></strong>
                    </div>
                    <a href="index.php?page=cameras" class="bouton bouton-contour" style="width:100%; justify-content:center; margin-top:16px;">Ouvrir la videosurveillance</a>
                </div>

            </div>
        </div>

    </div>
</main>
<?php require __DIR__ . '/partials/pied.php'; ?>
