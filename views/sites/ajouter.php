<?php
/**
 * ============================================================================
 * Fichier : views/sites/ajouter.php
 * Role    : Formulaire de creation d'un nouveau site logistique.
 * ============================================================================
 */
require __DIR__ . '/../partials/entete.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<main class="contenu-principal">
    <header class="barre-superieure">
        <div>
            <h1>Ajouter un site</h1>
            <p class="fil-ariane">Administration &gt; Sites &gt; Nouveau site</p>
        </div>
    </header>

    <div class="zone-page">

        <?php if (!empty($messageErreur)): ?>
            <div class="message-erreur" style="background:var(--rouge-alerte-fond); color:var(--rouge-alerte); border:1px solid var(--rouge-alerte); margin-bottom:20px;">
                <?= nettoyerChaine($messageErreur) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=site_ajouter" class="carte-formulaire">
            <input type="hidden" name="jeton_csrf" value="<?= genererJetonCSRF() ?>">

            <div class="grille-formulaire">
                <div class="champ-formulaire pleine-largeur">
                    <label for="nom_site">Nom du site *</label>
                    <input type="text" id="nom_site" name="nom_site" placeholder="Ex : Site Douala - Bonaberi" required value="<?= nettoyerChaine($_POST['nom_site'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="ville">Ville *</label>
                    <input type="text" id="ville" name="ville" required value="<?= nettoyerChaine($_POST['ville'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="type_site">Type de site *</label>
                    <select id="type_site" name="type_site" required>
                        <option value="depot_ciment">Depot de ciment</option>
                        <option value="carriere">Carriere</option>
                        <option value="station_carburant">Station carburant</option>
                        <option value="usine">Usine</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>

                <div class="champ-formulaire pleine-largeur">
                    <label for="adresse">Adresse *</label>
                    <input type="text" id="adresse" name="adresse" required value="<?= nettoyerChaine($_POST['adresse'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="latitude">Latitude GPS *</label>
                    <input type="number" id="latitude" name="latitude" step="0.0000001" placeholder="Ex : 4.0653" required value="<?= nettoyerChaine($_POST['latitude'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="longitude">Longitude GPS *</label>
                    <input type="number" id="longitude" name="longitude" step="0.0000001" placeholder="Ex : 9.6847" required value="<?= nettoyerChaine($_POST['longitude'] ?? '') ?>">
                </div>

                <div class="champ-formulaire pleine-largeur">
                    <label for="capacite_max_camions">Capacite maximale de camions</label>
                    <input type="number" id="capacite_max_camions" name="capacite_max_camions" min="1" value="<?= nettoyerChaine($_POST['capacite_max_camions'] ?? '50') ?>">
                </div>
            </div>

            <p style="font-size:12.5px; color:var(--texte-secondaire); margin-bottom:16px;">
                💡 Astuce : vous pouvez trouver les coordonnees GPS d'une adresse via Google Maps (clic droit sur le lieu).
            </p>

            <div style="display:flex; gap:12px;">
                <button type="submit" class="bouton bouton-orange">Enregistrer le site</button>
                <a href="index.php?page=sites" class="bouton bouton-contour">Annuler</a>
            </div>
        </form>

    </div>
</main>
<?php require __DIR__ . '/../partials/pied.php'; ?>
