<?php
/**
 * ============================================================================
 * Fichier : views/utilisateurs/ajouter.php
 * Role    : Formulaire de creation d'un compte (chef de site ou partenaire).
 *           Le formulaire s'adapte dynamiquement en JavaScript selon le
 *           role choisi (voir application.js, fonction gererFormulaireRole).
 * ============================================================================
 */
require __DIR__ . '/../partials/entete.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<main class="contenu-principal">
    <header class="barre-superieure">
        <div>
            <h1>Ajouter un utilisateur</h1>
            <p class="fil-ariane">Administration &gt; Utilisateurs &gt; Nouveau compte</p>
        </div>
    </header>

    <div class="zone-page">

        <?php if (!empty($messageErreur)): ?>
            <div class="message-erreur" style="background:var(--rouge-alerte-fond); color:var(--rouge-alerte); border:1px solid var(--rouge-alerte); margin-bottom:20px;">
                <?= nettoyerChaine($messageErreur) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=utilisateur_ajouter" class="carte-formulaire" id="formulaireUtilisateur">
            <input type="hidden" name="jeton_csrf" value="<?= genererJetonCSRF() ?>">

            <div class="grille-formulaire">
                <div class="champ-formulaire">
                    <label for="nom_complet">Nom complet *</label>
                    <input type="text" id="nom_complet" name="nom_complet" required value="<?= nettoyerChaine($_POST['nom_complet'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="email">Adresse email *</label>
                    <input type="email" id="email" name="email" required value="<?= nettoyerChaine($_POST['email'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="telephone">Telephone</label>
                    <input type="tel" id="telephone" name="telephone" value="<?= nettoyerChaine($_POST['telephone'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="mot_de_passe">Mot de passe provisoire *</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required>
                </div>

                <div class="champ-formulaire pleine-largeur">
                    <label for="role">Role *</label>
                    <select id="role" name="role" required onchange="basculerChampsSelonRole(this.value)">
                        <option value="chef_site">Chef de site</option>
                        <option value="partenaire">Partenaire</option>
                        <option value="admin">Administrateur</option>
                    </select>
                </div>

                <div class="champ-formulaire pleine-largeur" id="champSiteAffecte">
                    <label for="id_site">Site affecte *</label>
                    <select id="id_site" name="id_site">
                        <?php foreach ($tousLesSites as $site): ?>
                        <option value="<?= $site['id_site'] ?>"><?= nettoyerChaine($site['nom_site']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="champ-formulaire pleine-largeur" id="champEntreprisePartenaire" style="display:none;">
                    <label for="entreprise_partenaire">Nom de l'entreprise partenaire</label>
                    <input type="text" id="entreprise_partenaire" name="entreprise_partenaire" placeholder="Ex : BGFI Bank Cameroun">
                </div>
            </div>

            <div style="display:flex; gap:12px; margin-top:8px;">
                <button type="submit" class="bouton bouton-orange">Creer le compte</button>
                <a href="index.php?page=utilisateurs" class="bouton bouton-contour">Annuler</a>
            </div>
        </form>

    </div>
</main>

<script>
    /**
     * Affiche/masque dynamiquement le champ "site" ou "entreprise" selon
     * le role selectionne, pour ne presenter que les champs pertinents.
     */
    function basculerChampsSelonRole(roleSelectionne) {
        const champSite = document.getElementById('champSiteAffecte');
        const champEntreprise = document.getElementById('champEntreprisePartenaire');

        champSite.style.display = (roleSelectionne === 'chef_site') ? 'block' : 'none';
        champEntreprise.style.display = (roleSelectionne === 'partenaire') ? 'block' : 'none';
    }
    // On applique l'etat initial au chargement de la page
    basculerChampsSelonRole(document.getElementById('role').value);
</script>

<?php require __DIR__ . '/../partials/pied.php'; ?>
