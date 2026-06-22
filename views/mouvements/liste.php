<?php
/**
 * ============================================================================
 * Fichier : views/mouvements/liste.php
 * Role    : Historique complet des entrees/sorties de camions, avec le
 *           tonnage releve a la bascule pour chaque mouvement.
 * ============================================================================
 */
require __DIR__ . '/../partials/entete.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<main class="contenu-principal">
    <header class="barre-superieure">
        <div>
            <h1>Entrees / Sorties</h1>
            <p class="fil-ariane">Operations &gt; Controle des mouvements</p>
        </div>
        <a href="index.php?page=mouvement_enregistrer" class="bouton bouton-orange">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            Enregistrer un mouvement
        </a>
    </header>

    <div class="zone-page">

        <div class="bandeau-page bandeau-mouvements">
            <div class="bandeau-page-contenu">
                <div class="bandeau-page-eyebrow">Controle d'acces au site</div>
                <h1>Chaque camion, trace a l'entree comme a la sortie</h1>
                <p>Identite du chauffeur, tonnage a la bascule et niveau de carburant, enregistres a chaque passage au portail.</p>
            </div>
        </div>

        <?php if (isset($_GET['ajout']) && $_GET['ajout'] === 'succes'): ?>
            <div style="background:var(--vert-securite-fond); color:var(--vert-securite); padding:14px 20px; border-radius:10px; margin-bottom:22px; font-size:14px; font-weight:600;">
                ✓ Le mouvement a ete enregistre avec succes.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['alerte']) && $_GET['alerte'] === 'surcharge'): ?>
            <div style="background:var(--rouge-alerte-fond); color:var(--rouge-alerte); padding:14px 20px; border-radius:10px; margin-bottom:22px; font-size:14px; font-weight:600;">
                ⚠ Mouvement enregistre, mais une SURCHARGE a ete detectee a la bascule. Une alerte critique a ete generee automatiquement.
            </div>
        <?php endif; ?>

        <div class="conteneur-tableau">
            <table class="tableau-donnees">
                <thead>
                    <tr>
                        <th>Mouvement</th>
                        <th>Camion</th>
                        <th>Chauffeur</th>
                        <th>Site</th>
                        <th>Tonnage bascule</th>
                        <th>Carburant</th>
                        <th>Enregistre par</th>
                        <th>Date / heure</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($listeMovements)): ?>
                    <tr><td colspan="8" style="text-align:center; color:var(--texte-secondaire); padding:32px;">Aucun mouvement enregistre pour le moment.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($listeMovements as $mvt): ?>
                    <tr>
                        <td>
                            <span class="puce-mouvement <?= $mvt['type_mouvement'] === 'entree' ? 'puce-entree' : 'puce-sortie' ?>">
                                <?= $mvt['type_mouvement'] === 'entree' ? '↓ Entree' : '↑ Sortie' ?>
                            </span>
                        </td>
                        <td><strong><?= nettoyerChaine($mvt['immatriculation']) ?></strong><br><span style="font-size:11.5px; color:var(--texte-secondaire);"><?= ucfirst($mvt['type_marchandise']) ?></span></td>
                        <td><?= nettoyerChaine($mvt['prenom_chauffeur'] . ' ' . $mvt['nom_chauffeur']) ?></td>
                        <td><?= nettoyerChaine($mvt['nom_site']) ?></td>
                        <td><?= $mvt['tonnage_bascule'] ? '<strong>' . number_format((float) $mvt['tonnage_bascule'], 2) . ' t</strong>' : '<span style="color:var(--texte-secondaire);">—</span>' ?></td>
                        <td><?= $mvt['niveau_carburant_releve'] ? number_format((float) $mvt['niveau_carburant_releve'], 0) . '%' : '<span style="color:var(--texte-secondaire);">—</span>' ?></td>
                        <td style="font-size:12.5px; color:var(--texte-secondaire);"><?= nettoyerChaine($mvt['nom_agent']) ?></td>
                        <td style="color:var(--texte-secondaire); font-size:12.5px;"><?= date('d/m/Y H:i', strtotime($mvt['date_heure'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</main>
<?php require __DIR__ . '/../partials/pied.php'; ?>
