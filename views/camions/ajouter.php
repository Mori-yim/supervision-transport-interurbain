<?php
/**
 * ============================================================================
 * Fichier : views/camions/ajouter.php
 * Role    : Formulaire d'ajout d'un nouveau camion a la flotte.
 * ============================================================================
 */
require __DIR__ . '/../partials/entete.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<main class="contenu-principal">
    <header class="barre-superieure">
        <div>
            <h1>Ajouter un camion</h1>
            <p class="fil-ariane">Operations &gt; Flotte &gt; Nouveau camion</p>
        </div>
    </header>

    <div class="zone-page">

        <?php if (!empty($messageErreur)): ?>
            <div class="message-erreur" style="background:var(--rouge-alerte-fond); color:var(--rouge-alerte); border:1px solid var(--rouge-alerte); margin-bottom:20px;">
                <?= nettoyerChaine($messageErreur) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=camion_ajouter" class="carte-formulaire">
            <input type="hidden" name="jeton_csrf" value="<?= genererJetonCSRF() ?>">

            <div class="grille-formulaire">
                <div class="champ-formulaire">
                    <label for="immatriculation">Immatriculation *</label>
                    <input type="text" id="immatriculation" name="immatriculation" placeholder="LT 1234 CM" required value="<?= nettoyerChaine($_POST['immatriculation'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="type_marchandise">Type de marchandise *</label>
                    <select id="type_marchandise" name="type_marchandise" required>
                        <option value="ciment">Ciment</option>
                        <option value="carburant">Carburant</option>
                        <option value="materiaux">Materiaux</option>
                        <option value="mixte">Mixte</option>
                    </select>
                </div>

                <div class="champ-formulaire">
                    <label for="marque">Marque *</label>
                    <input type="text" id="marque" name="marque" placeholder="MAN, Mercedes-Benz, Scania..." required value="<?= nettoyerChaine($_POST['marque'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="modele">Modele *</label>
                    <input type="text" id="modele" name="modele" placeholder="TGS 33.440" required value="<?= nettoyerChaine($_POST['modele'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="tonnage_max">Tonnage maximal (tonnes) *</label>
                    <input type="number" id="tonnage_max" name="tonnage_max" step="0.1" min="1" placeholder="32" required value="<?= nettoyerChaine($_POST['tonnage_max'] ?? '') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="capacite_reservoir_litres">Capacite du reservoir (litres)</label>
                    <input type="number" id="capacite_reservoir_litres" name="capacite_reservoir_litres" min="50" placeholder="400" value="<?= nettoyerChaine($_POST['capacite_reservoir_litres'] ?? '400') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="niveau_carburant_pourcentage">Niveau de carburant actuel (%)</label>
                    <input type="number" id="niveau_carburant_pourcentage" name="niveau_carburant_pourcentage" min="0" max="100" value="<?= nettoyerChaine($_POST['niveau_carburant_pourcentage'] ?? '100') ?>">
                </div>

                <div class="champ-formulaire">
                    <label for="annee_mise_en_service">Annee de mise en service</label>
                    <input type="number" id="annee_mise_en_service" name="annee_mise_en_service" min="1990" max="<?= date('Y') ?>" value="<?= nettoyerChaine($_POST['annee_mise_en_service'] ?? date('Y')) ?>">
                </div>

                <?php if ($_SESSION['role'] === 'admin'): ?>
                <div class="champ-formulaire pleine-largeur">
                    <label for="id_site_rattachement">Site de rattachement *</label>
                    <select id="id_site_rattachement" name="id_site_rattachement" required>
                        <?php foreach ($tousLesSites as $site): ?>
                        <option value="<?= $site['id_site'] ?>"><?= nettoyerChaine($site['nom_site']) ?> — <?= nettoyerChaine($site['ville']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
            </div>

            <div style="display:flex; gap:12px; margin-top:24px;">
                <button type="submit" class="bouton bouton-orange">Enregistrer le camion</button>
                <a href="index.php?page=camions" class="bouton bouton-contour">Annuler</a>
            </div>
        </form>

    </div>
</main>
<?php require __DIR__ . '/../partials/pied.php'; ?>
