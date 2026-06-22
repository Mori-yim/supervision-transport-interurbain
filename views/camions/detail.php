<?php
/**
 * ============================================================================
 * Fichier : views/camions/detail.php
 * Role    : Fiche complete d'un camion : caracteristiques techniques et
 *           historique de tous ses mouvements (tracabilite complete).
 * ============================================================================
 */
require __DIR__ . '/../partials/entete.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<main class="contenu-principal">
    <header class="barre-superieure">
        <div>
            <h1><?= nettoyerChaine($camion['immatriculation']) ?></h1>
            <p class="fil-ariane">Operations &gt; Flotte &gt; Detail du camion</p>
        </div>
        <a href="index.php?page=camions" class="bouton bouton-contour">← Retour a la flotte</a>
    </header>

    <div class="zone-page">

        <div style="display:grid; grid-template-columns: 360px 1fr; gap:24px; align-items:start;">

            <!-- ===================== Fiche technique ===================== -->
            <div class="conteneur-tableau" style="padding:24px;">
                <div class="fiche-camion-image marchandise-<?= $camion['type_marchandise'] ?>" style="border-radius:12px; margin-bottom:18px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 16V6a1 1 0 011-1h9v11M3 16h11M14 16h7l-1.5-5H14z"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/></svg>
                </div>

                <span class="fiche-camion-statut statut-<?= $camion['statut'] ?>" style="position:static; display:inline-block; margin-bottom:14px;">
                    <?= ucfirst(str_replace('_', ' ', $camion['statut'])) ?>
                </span>

                <h3 style="font-size:18px; margin-bottom:2px;"><?= nettoyerChaine($camion['marque'] . ' ' . $camion['modele']) ?></h3>
                <p style="font-size:13px; color:var(--texte-secondaire); margin-bottom:18px;">Mis en service en <?= nettoyerChaine($camion['annee_mise_en_service']) ?></p>

                <div class="fiche-camion-ligne-pointillee"></div>

                <div style="font-size:13.5px; line-height:2.2;">
                    <div style="display:flex; justify-content:space-between;"><span style="color:var(--texte-secondaire);">Type marchandise</span><strong><?= ucfirst($camion['type_marchandise']) ?></strong></div>
                    <div style="display:flex; justify-content:space-between;"><span style="color:var(--texte-secondaire);">Tonnage max</span><strong><?= number_format((float) $camion['tonnage_max'], 1) ?> t</strong></div>
                    <div style="display:flex; justify-content:space-between;"><span style="color:var(--texte-secondaire);">Reservoir</span><strong><?= $camion['capacite_reservoir_litres'] ?> L</strong></div>
                    <div style="display:flex; justify-content:space-between;"><span style="color:var(--texte-secondaire);">Site</span><strong><?= nettoyerChaine($camion['nom_site']) ?></strong></div>
                    <div style="display:flex; justify-content:space-between;"><span style="color:var(--texte-secondaire);">Ville</span><strong><?= nettoyerChaine($camion['ville']) ?></strong></div>
                </div>

                <div class="fiche-camion-ligne-pointillee"></div>

                <div class="fiche-camion-jauge-conteneur">
                    <span class="fiche-camion-jauge-label">Carburant</span>
                    <div class="fiche-camion-jauge-fond">
                        <?php $niveauCarburantCamion = (float) $camion['niveau_carburant_pourcentage']; ?>
                        <div class="fiche-camion-jauge-remplissage <?= $niveauCarburantCamion < 30 ? 'niveau-bas' : ($niveauCarburantCamion < 60 ? 'niveau-moyen' : '') ?>" style="width:<?= $niveauCarburantCamion ?>%;"></div>
                    </div>
                    <span class="fiche-camion-jauge-valeur"><?= number_format($niveauCarburantCamion, 0) ?>%</span>
                </div>
            </div>

            <!-- ===================== Historique des mouvements ===================== -->
            <div class="conteneur-tableau">
                <div style="padding:20px 22px 4px;">
                    <h3 style="font-size:16px;">Historique des mouvements</h3>
                    <p style="font-size:13px; color:var(--texte-secondaire); margin-top:2px;">Tracabilite complete des entrees, sorties et pesees de ce camion.</p>
                </div>
                <table class="tableau-donnees">
                    <thead>
                        <tr>
                            <th>Mouvement</th>
                            <th>Chauffeur</th>
                            <th>Site</th>
                            <th>Tonnage bascule</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($historiqueMovements)): ?>
                        <tr><td colspan="5" style="text-align:center; color:var(--texte-secondaire); padding:32px;">Aucun mouvement enregistre pour ce camion.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($historiqueMovements as $mvt): ?>
                        <tr>
                            <td>
                                <span class="puce-mouvement <?= $mvt['type_mouvement'] === 'entree' ? 'puce-entree' : 'puce-sortie' ?>">
                                    <?= $mvt['type_mouvement'] === 'entree' ? '↓ Entree' : '↑ Sortie' ?>
                                </span>
                            </td>
                            <td><?= nettoyerChaine($mvt['prenom_chauffeur'] . ' ' . $mvt['nom_chauffeur']) ?></td>
                            <td><?= nettoyerChaine($mvt['nom_site']) ?></td>
                            <td><?= $mvt['tonnage_bascule'] ? number_format((float) $mvt['tonnage_bascule'], 2) . ' t' : '—' ?></td>
                            <td style="color:var(--texte-secondaire);"><?= date('d/m/Y H:i', strtotime($mvt['date_heure'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>

    </div>
</main>
<?php require __DIR__ . '/../partials/pied.php'; ?>
