<?php
/**
 * ============================================================================
 * Fichier : views/partials/sidebar.php
 * Role    : Barre de navigation laterale, commune a toutes les pages de
 *           l'application UNE FOIS connecte. Le contenu des liens change
 *           selon le role de l'utilisateur connecte (admin/chef_site/partenaire).
 *
 * Ce fichier est un "partial" : un morceau de vue reutilisable, inclus
 * dans chaque page via require, pour eviter de dupliquer le HTML partout.
 * ============================================================================
 */

// On recupere le role et la page active pour mettre en surbrillance le bon lien
$roleConnecte = $_SESSION['role'] ?? '';
$pageActive = $_GET['page'] ?? '';

// Petite fonction d'aide locale pour ajouter la classe "actif" au bon endroit
if (!function_exists('classeSiActif')) {
    function classeSiActif($pageActive, ...$pagesACorrespondre)
    {
        return in_array($pageActive, $pagesACorrespondre, true) ? 'actif' : '';
    }
}
?>
<aside class="sidebar" id="sidebarPrincipale">
    <div class="sidebar-entete">
        <div class="connexion-logo-icone">TC</div>
        <div class="connexion-logo-texte">TADPELE<span>CAM</span></div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-section-titre">Pilotage</div>

        <a href="index.php?page=tableau_bord" class="sidebar-lien <?= classeSiActif($pageActive, 'tableau_bord') ?>">
            <svg class="icone-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
            Tableau de bord
        </a>

        <a href="index.php?page=carte_suivi" class="sidebar-lien <?= classeSiActif($pageActive, 'carte_suivi') ?>">
            <svg class="icone-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
            Suivi GPS temps reel
        </a>

        <div class="sidebar-section-titre">Operations</div>

        <a href="index.php?page=camions" class="sidebar-lien <?= classeSiActif($pageActive, 'camions', 'camion_detail', 'camion_ajouter') ?>">
            <svg class="icone-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 16V6a1 1 0 011-1h9v11M3 16h11M3 16v1a1 1 0 001 1h1m9-2h4.5a1 1 0 00.95-.68L21 11h-7M14 16v2a1 1 0 001 1h1m0-3a2 2 0 104 0 2 2 0 00-4 0zM6 17a2 2 0 104 0 2 2 0 00-4 0z"/></svg>
            Flotte de camions
        </a>

        <a href="index.php?page=chauffeurs" class="sidebar-lien <?= classeSiActif($pageActive, 'chauffeurs', 'chauffeur_detail', 'chauffeur_ajouter') ?>">
            <svg class="icone-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a7 7 0 0114 0v1"/></svg>
            Chauffeurs
        </a>

        <?php if ($roleConnecte !== 'partenaire'): ?>
        <a href="index.php?page=mouvements" class="sidebar-lien <?= classeSiActif($pageActive, 'mouvements', 'mouvement_enregistrer') ?>">
            <svg class="icone-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 8l4 4m0 0l-4 4m4-4H3"/><path d="M7 16l-4-4m0 0l4-4m-4 4h18" opacity="0"/></svg>
            Entrees / Sorties
        </a>
        <?php endif; ?>

        <a href="index.php?page=cameras" class="sidebar-lien <?= classeSiActif($pageActive, 'cameras') ?>">
            <svg class="icone-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            Videosurveillance
        </a>

        <a href="index.php?page=rapports" class="sidebar-lien <?= classeSiActif($pageActive, 'rapports') ?>">
            <svg class="icone-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 17v-6m4 6V7m4 10v-3M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
            Rapports &amp; statistiques
        </a>

        <?php if ($roleConnecte === 'admin'): ?>
        <div class="sidebar-section-titre">Administration</div>

        <a href="index.php?page=sites" class="sidebar-lien <?= classeSiActif($pageActive, 'sites', 'site_ajouter') ?>">
            <svg class="icone-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/></svg>
            Sites logistiques
        </a>

        <a href="index.php?page=utilisateurs" class="sidebar-lien <?= classeSiActif($pageActive, 'utilisateurs', 'utilisateur_ajouter') ?>">
            <svg class="icone-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 20h5v-1a4 4 0 00-3-3.87M9 20H4v-1a4 4 0 013-3.87m6-5.13a4 4 0 11-8 0 4 4 0 018 0zm6 3a4 4 0 10-8 0 4 4 0 008 0z" transform="translate(0,0)"/><circle cx="9" cy="9" r="4"/><path d="M17 11a4 4 0 100-8"/><path d="M3 20v-1a4 4 0 014-4h4a4 4 0 014 4v1"/><path d="M21 20v-1a4 4 0 00-3-3.87"/></svg>
            Comptes utilisateurs
        </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-pied">
        <div class="avatar-utilisateur"><?= strtoupper(substr($_SESSION['nom_complet'] ?? '?', 0, 1)) ?></div>
        <div class="sidebar-pied-infos">
            <div class="sidebar-pied-nom"><?= nettoyerChaine($_SESSION['nom_complet'] ?? '') ?></div>
            <div class="sidebar-pied-role"><?= nettoyerChaine(str_replace('_', ' ', $roleConnecte)) ?></div>
        </div>
        <a href="index.php?page=deconnexion" class="lien-deconnexion" title="Se deconnecter">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
        </a>
    </div>
</aside>
