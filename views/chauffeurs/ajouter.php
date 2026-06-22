<?php
/**
 * ============================================================================
 * Fichier : views/chauffeurs/ajouter.php
 * Role    : Formulaire d'enregistrement d'un nouveau chauffeur.
 * ============================================================================
 */
require __DIR__ . '/../partials/entete.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<main class="contenu-principal">
    <header class="barre-superieure">
        <div>
            <h1>Ajouter un chauffeur</h1>
            <p class="fil-ariane">Operations &gt; Chauffeurs &gt; Nouveau chauffeur</p>
        </div>
    </header>

    <div class="zone-page">

        <?php if (!empty($messageErreur)): ?>
            <div class="message-erreur" style="background:var(--rouge-alerte-fond); color:var(--rouge-alerte); border:1px solid var(--rouge-alerte); margin-bottom:20px;">
                <?= nettoyerChaine($messageErreur) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=chauffeur_ajouter" class="carte-formulaire">
            <input type="hidden" name="jeton_csrf" value="<?= genererJetonCSRF() ?>">

            <div class="grille-formulaire">
                <div class="champ-formulaire">
                    <label for="matricule_chauffeur">Matricule chauffeur</label>
                    <input type="text" id="matricule_chauffeur" name="matricule_chauffeur" placeholder="CH-2026-004 (genere si vide)" value="<?= nettoyerChaine($_POST['matricule_chauffeur'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="telephone">Telephone *</label>
                    <input type="tel" id="telephone" name="telephone" placeholder="+237 6XX XX XX XX" required value="<?= nettoyerChaine($_POST['telephone'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="nom">Nom *</label>
                    <input type="text" id="nom" name="nom" required value="<?= nettoyerChaine($_POST['nom'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="prenom">Prenom *</label>
                    <input type="text" id="prenom" name="prenom" required value="<?= nettoyerChaine($_POST['prenom'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="numero_cni">Numero CNI *</label>
                    <input type="text" id="numero_cni" name="numero_cni" required value="<?= nettoyerChaine($_POST['numero_cni'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="numero_permis">Numero de permis *</label>
                    <input type="text" id="numero_permis" name="numero_permis" required value="<?= nettoyerChaine($_POST['numero_permis'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="categorie_permis">Categorie de permis *</label>
                    <select id="categorie_permis" name="categorie_permis" required>
                        <option value="C">C (poids lourd)</option>
                        <option value="CE">CE (poids lourd + remorque)</option>
                    </select>
                </div>

                <div class="champ-formulaire">
                    <label for="date_expiration_permis">Date d'expiration du permis *</label>
                    <input type="date" id="date_expiration_permis" name="date_expiration_permis" required value="<?= nettoyerChaine($_POST['date_expiration_permis'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="anciennete_annees">Anciennete (annees)</label>
                    <input type="number" id="anciennete_annees" name="anciennete_annees" min="0" value="<?= nettoyerChaine($_POST['anciennete_annees'] ?? '0') ?>">
                </div>
            </div>

            <div style="display:flex; gap:12px; margin-top:24px;">
                <button type="submit" class="bouton bouton-orange">Enregistrer le chauffeur</button>
                <a href="index.php?page=chauffeurs" class="bouton bouton-contour">Annuler</a>
            </div>
        </form>

    </div>
</main>
<?php require __DIR__ . '/../partials/pied.php'; ?>
