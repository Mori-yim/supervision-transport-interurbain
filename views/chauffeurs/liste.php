<?php
/**
 * ============================================================================
 * Fichier : views/chauffeurs/liste.php
 * Role    : Tableau de tous les chauffeurs avec leur identite, permis et
 *           statut. Permet de "connaitre l'identite du chauffeur" en un coup
 *           d'oeil, comme demande dans le cahier des charges.
 * ============================================================================
 */
require __DIR__ . '/../partials/entete.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<main class="contenu-principal">
    <header class="barre-superieure">
        <div>
            <h1>Chauffeurs</h1>
            <p class="fil-ariane">Operations &gt; Chauffeurs</p>
        </div>
        <?php if (in_array($_SESSION['role'], ['admin', 'chef_site'], true)): ?>
        <a href="index.php?page=chauffeur_ajouter" class="bouton bouton-orange">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            Ajouter un chauffeur
        </a>
        <?php endif; ?>
    </header>

    <div class="zone-page">

        <div class="bandeau-page bandeau-chauffeurs">
            <div class="bandeau-page-contenu">
                <div class="bandeau-page-eyebrow"><?= count($listeChauffeurs) ?> chauffeur(s) enregistre(s)</div>
                <h1>Identite et conformite de chaque chauffeur</h1>
                <p>Permis de conduire, anciennete et note de securite, verifiables a tout moment.</p>
            </div>
        </div>

        <?php if (isset($_GET['ajout']) && $_GET['ajout'] === 'succes'): ?>
            <div style="background:var(--vert-securite-fond); color:var(--vert-securite); padding:14px 20px; border-radius:10px; margin-bottom:22px; font-size:14px; font-weight:600;">
                ✓ Le chauffeur a ete ajoute avec succes.
            </div>
        <?php endif; ?>

        <div class="conteneur-tableau">
            <table class="tableau-donnees">
                <thead>
                    <tr>
                        <th>Chauffeur</th>
                        <th>Matricule</th>
                        <th>Permis</th>
                        <th>Expiration permis</th>
                        <th>Anciennete</th>
                        <th>Note securite</th>
                        <th>Statut</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($listeChauffeurs)): ?>
                    <tr><td colspan="8" style="text-align:center; color:var(--texte-secondaire); padding:32px;">Aucun chauffeur enregistre pour le moment.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($listeChauffeurs as $chauffeur):
                        $permisBientotExpire = strtotime($chauffeur['date_expiration_permis']) < strtotime('+30 days');
                    ?>
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div class="avatar-utilisateur" style="background-color:var(--orange-route-clair); color:var(--orange-route-fonce);">
                                    <?= strtoupper(substr($chauffeur['prenom'], 0, 1) . substr($chauffeur['nom'], 0, 1)) ?>
                                </div>
                                <strong><?= nettoyerChaine($chauffeur['prenom'] . ' ' . $chauffeur['nom']) ?></strong>
                            </div>
                        </td>
                        <td><?= nettoyerChaine($chauffeur['matricule_chauffeur']) ?></td>
                        <td><?= nettoyerChaine($chauffeur['categorie_permis']) ?> — <?= nettoyerChaine($chauffeur['numero_permis']) ?></td>
                        <td>
                            <span style="color:<?= $permisBientotExpire ? 'var(--rouge-alerte)' : 'var(--texte-principal)' ?>; font-weight:<?= $permisBientotExpire ? '700' : '400' ?>;">
                                <?= date('d/m/Y', strtotime($chauffeur['date_expiration_permis'])) ?>
                                <?= $permisBientotExpire ? ' ⚠' : '' ?>
                            </span>
                        </td>
                        <td><?= $chauffeur['anciennete_annees'] ?> an(s)</td>
                        <td><strong><?= number_format((float) $chauffeur['note_securite'], 1) ?>/10</strong></td>
                        <td><span class="fiche-camion-statut statut-<?= $chauffeur['statut'] ?>" style="position:static; display:inline-block;"><?= ucfirst(str_replace('_', ' ', $chauffeur['statut'])) ?></span></td>
                        <td><a href="index.php?page=chauffeur_detail&id=<?= $chauffeur['id_chauffeur'] ?>" class="lien-voir-detail">Voir →</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</main>
<?php require __DIR__ . '/../partials/pied.php'; ?>
