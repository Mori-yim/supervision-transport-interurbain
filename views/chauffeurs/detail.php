<?php
/**
 * ============================================================================
 * Fichier : views/chauffeurs/detail.php
 * Role    : Fiche d'identite complete d'un chauffeur.
 * ============================================================================
 */
require __DIR__ . '/../partials/entete.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<main class="contenu-principal">
    <header class="barre-superieure">
        <div>
            <h1><?= nettoyerChaine($chauffeur['prenom'] . ' ' . $chauffeur['nom']) ?></h1>
            <p class="fil-ariane">Operations &gt; Chauffeurs &gt; Fiche d'identite</p>
        </div>
        <a href="index.php?page=chauffeurs" class="bouton bouton-contour">← Retour a la liste</a>
    </header>

    <div class="zone-page">

        <?php if ($joursAvantExpirationPermis <= 30): ?>
        <div style="background:var(--rouge-alerte-fond); color:var(--rouge-alerte); padding:14px 20px; border-radius:10px; margin-bottom:22px; font-size:14px; font-weight:600;">
            ⚠ Le permis de ce chauffeur expire dans <?= max($joursAvantExpirationPermis, 0) ?> jour(s). Pensez a anticiper le renouvellement.
        </div>
        <?php endif; ?>

        <div style="display:grid; grid-template-columns: 340px 1fr; gap:24px; align-items:start;">

            <div class="conteneur-tableau" style="padding:28px; text-align:center;">
                <div class="avatar-utilisateur" style="width:80px; height:80px; font-size:28px; margin:0 auto 16px; background-color:var(--orange-route-clair); color:var(--orange-route-fonce);">
                    <?= strtoupper(substr($chauffeur['prenom'], 0, 1) . substr($chauffeur['nom'], 0, 1)) ?>
                </div>
                <h2 style="font-size:19px;"><?= nettoyerChaine($chauffeur['prenom'] . ' ' . $chauffeur['nom']) ?></h2>
                <p style="font-size:13px; color:var(--texte-secondaire); margin-bottom:14px;"><?= nettoyerChaine($chauffeur['matricule_chauffeur']) ?></p>

                <span class="fiche-camion-statut statut-<?= $chauffeur['statut'] ?>" style="position:static; display:inline-block;">
                    <?= ucfirst(str_replace('_', ' ', $chauffeur['statut'])) ?>
                </span>

                <div class="fiche-camion-ligne-pointillee"></div>

                <div style="text-align:left; font-size:13.5px; line-height:2.3;">
                    <div style="display:flex; justify-content:space-between;"><span style="color:var(--texte-secondaire);">Telephone</span><strong><?= nettoyerChaine($chauffeur['telephone']) ?></strong></div>
                    <div style="display:flex; justify-content:space-between;"><span style="color:var(--texte-secondaire);">Numero CNI</span><strong><?= nettoyerChaine($chauffeur['numero_cni']) ?></strong></div>
                    <div style="display:flex; justify-content:space-between;"><span style="color:var(--texte-secondaire);">Anciennete</span><strong><?= $chauffeur['anciennete_annees'] ?> an(s)</strong></div>
                    <div style="display:flex; justify-content:space-between;"><span style="color:var(--texte-secondaire);">Note securite</span><strong><?= number_format((float) $chauffeur['note_securite'], 1) ?>/10</strong></div>
                </div>
            </div>

            <div style="display:flex; flex-direction:column; gap:20px;">

                <div class="conteneur-tableau" style="padding:24px;">
                    <h3 style="font-size:16px; margin-bottom:18px;">Permis de conduire</h3>
                    <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:18px;">
                        <div>
                            <div style="font-size:12px; color:var(--texte-secondaire); margin-bottom:4px;">Numero</div>
                            <strong style="font-family:var(--police-titres); font-size:15px;"><?= nettoyerChaine($chauffeur['numero_permis']) ?></strong>
                        </div>
                        <div>
                            <div style="font-size:12px; color:var(--texte-secondaire); margin-bottom:4px;">Categorie</div>
                            <strong style="font-family:var(--police-titres); font-size:15px;"><?= nettoyerChaine($chauffeur['categorie_permis']) ?></strong>
                        </div>
                        <div>
                            <div style="font-size:12px; color:var(--texte-secondaire); margin-bottom:4px;">Expiration</div>
                            <strong style="font-family:var(--police-titres); font-size:15px; color:<?= $joursAvantExpirationPermis <= 30 ? 'var(--rouge-alerte)' : 'var(--texte-principal)' ?>;">
                                <?= date('d/m/Y', strtotime($chauffeur['date_expiration_permis'])) ?>
                            </strong>
                        </div>
                    </div>
                </div>

                <div class="conteneur-tableau" style="padding:24px;">
                    <h3 style="font-size:16px; margin-bottom:6px;">Note de securite</h3>
                    <p style="font-size:13px; color:var(--texte-secondaire); margin-bottom:14px;">Evaluee selon le respect des consignes et l'historique d'incidents.</p>
                    <?php $noteSecuriteChauffeur = (float) $chauffeur['note_securite']; ?>
                    <div class="fiche-camion-jauge-fond" style="height:10px;">
                        <div class="fiche-camion-jauge-remplissage" style="width:<?= ($noteSecuriteChauffeur / 10) * 100 ?>%; background-color:<?= $noteSecuriteChauffeur >= 8 ? 'var(--vert-securite)' : ($noteSecuriteChauffeur >= 5 ? 'var(--jaune-bascule)' : 'var(--rouge-alerte)') ?>;"></div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</main>
<?php require __DIR__ . '/../partials/pied.php'; ?>
