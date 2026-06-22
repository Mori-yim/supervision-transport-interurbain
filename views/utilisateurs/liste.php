<?php
/**
 * ============================================================================
 * Fichier : views/utilisateurs/liste.php
 * Role    : Tableau de gestion de tous les comptes (admin, chefs de site,
 *           partenaires), avec activation/suspension rapide.
 * ============================================================================
 */
require __DIR__ . '/../partials/entete.php';
require __DIR__ . '/../partials/sidebar.php';

// Couleurs d'etiquette associees a chaque role, pour une lecture rapide
$couleursParRole = [
    'admin' => ['fond' => 'var(--rouge-alerte-fond)', 'texte' => 'var(--rouge-alerte)'],
    'chef_site' => ['fond' => 'var(--orange-route-clair)', 'texte' => 'var(--orange-route-fonce)'],
    'partenaire' => ['fond' => '#E4ECF5', 'texte' => '#3B5C82'],
];
?>
<main class="contenu-principal">
    <header class="barre-superieure">
        <div>
            <h1>Comptes utilisateurs</h1>
            <p class="fil-ariane">Administration &gt; Utilisateurs</p>
        </div>
        <a href="index.php?page=utilisateur_ajouter" class="bouton bouton-orange">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            Ajouter un utilisateur
        </a>
    </header>

    <div class="zone-page">

        <div class="bandeau-page bandeau-utilisateurs">
            <div class="bandeau-page-contenu">
                <div class="bandeau-page-eyebrow"><?= count($listeUtilisateurs) ?> compte(s) enregistre(s)</div>
                <h1>Qui a acces a quoi, et depuis quand</h1>
                <p>Gerez les acces des chefs de site et des partenaires en toute securite.</p>
            </div>
        </div>

        <?php if (isset($_GET['ajout']) && $_GET['ajout'] === 'succes'): ?>
            <div style="background:var(--vert-securite-fond); color:var(--vert-securite); padding:14px 20px; border-radius:10px; margin-bottom:22px; font-size:14px; font-weight:600;">
                ✓ Le compte a ete cree avec succes.
            </div>
        <?php endif; ?>

        <div class="conteneur-tableau">
            <table class="tableau-donnees">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Role</th>
                        <th>Site / Entreprise</th>
                        <th>Derniere connexion</th>
                        <th>Statut</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listeUtilisateurs as $utilisateur): ?>
                    <tr>
                        <td>
                            <strong><?= nettoyerChaine($utilisateur['nom_complet']) ?></strong><br>
                            <span style="font-size:12px; color:var(--texte-secondaire);"><?= nettoyerChaine($utilisateur['email']) ?></span>
                        </td>
                        <td>
                            <span style="background:<?= $couleursParRole[$utilisateur['role']]['fond'] ?>; color:<?= $couleursParRole[$utilisateur['role']]['texte'] ?>; padding:4px 11px; border-radius:20px; font-size:12px; font-weight:700;">
                                <?= ucfirst(str_replace('_', ' ', $utilisateur['role'])) ?>
                            </span>
                        </td>
                        <td><?= nettoyerChaine($utilisateur['nom_site'] ?? $utilisateur['entreprise_partenaire'] ?? '—') ?></td>
                        <td style="font-size:12.5px; color:var(--texte-secondaire);">
                            <?= $utilisateur['derniere_connexion'] ? date('d/m/Y H:i', strtotime($utilisateur['derniere_connexion'])) : 'Jamais connecte' ?>
                        </td>
                        <td>
                            <span class="fiche-camion-statut statut-<?= $utilisateur['statut_compte'] === 'actif' ? 'disponible' : 'suspendu' ?>" style="position:static; display:inline-block;">
                                <?= ucfirst($utilisateur['statut_compte']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ((int) $utilisateur['id_utilisateur'] !== (int) $_SESSION['id_utilisateur']): ?>
                                <?php if ($utilisateur['statut_compte'] === 'actif'): ?>
                                <a href="index.php?page=utilisateurs&changer_statut=suspendre&id=<?= $utilisateur['id_utilisateur'] ?>" style="font-size:12.5px; color:var(--rouge-alerte); font-weight:600;" onclick="return confirm('Suspendre ce compte ?');">Suspendre</a>
                                <?php else: ?>
                                <a href="index.php?page=utilisateurs&changer_statut=activer&id=<?= $utilisateur['id_utilisateur'] ?>" style="font-size:12.5px; color:var(--vert-securite); font-weight:600;">Reactiver</a>
                                <?php endif; ?>
                            <?php else: ?>
                                <span style="font-size:12px; color:var(--texte-secondaire);">(vous)</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</main>
<?php require __DIR__ . '/../partials/pied.php'; ?>
