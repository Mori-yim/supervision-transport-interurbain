<?php
/**
 * ============================================================================
 * Fichier : views/mouvements/enregistrer.php
 * Role    : Formulaire utilise par le chef de site a chaque passage de
 *           camion au portail. C'est l'ecran le plus utilise au quotidien.
 * ============================================================================
 */
require __DIR__ . '/../partials/entete.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<main class="contenu-principal">
    <header class="barre-superieure">
        <div>
            <h1>Enregistrer un mouvement</h1>
            <p class="fil-ariane">Operations &gt; Mouvements &gt; Nouveau controle</p>
        </div>
    </header>

    <div class="zone-page">

        <?php if (!empty($messageErreur)): ?>
            <div class="message-erreur" style="background:var(--rouge-alerte-fond); color:var(--rouge-alerte); border:1px solid var(--rouge-alerte); margin-bottom:20px;">
                <?= nettoyerChaine($messageErreur) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=mouvement_enregistrer" class="carte-formulaire" style="max-width:820px;">
            <input type="hidden" name="jeton_csrf" value="<?= genererJetonCSRF() ?>">

            <!-- Choix du type de mouvement, presente comme deux gros boutons radio -->
            <div class="champ-formulaire pleine-largeur" style="margin-bottom:24px;">
                <label>Type de mouvement *</label>
                <div style="display:flex; gap:14px;">
                    <label style="flex:1; display:flex; align-items:center; gap:10px; padding:16px; border:2px solid var(--bordure-claire); border-radius:12px; cursor:pointer;">
                        <input type="radio" name="type_mouvement" value="entree" checked style="width:auto;">
                        <span>↓ <strong>Entree</strong> sur le site</span>
                    </label>
                    <label style="flex:1; display:flex; align-items:center; gap:10px; padding:16px; border:2px solid var(--bordure-claire); border-radius:12px; cursor:pointer;">
                        <input type="radio" name="type_mouvement" value="sortie" style="width:auto;">
                        <span>↑ <strong>Sortie</strong> du site</span>
                    </label>
                </div>
            </div>

            <div class="grille-formulaire">
                <div class="champ-formulaire">
                    <label for="id_camion">Camion *</label>
                    <select id="id_camion" name="id_camion" required>
                        <option value="">Selectionner un camion</option>
                        <?php foreach ($listeCamions as $camion): ?>
                        <option value="<?= $camion['id_camion'] ?>"><?= nettoyerChaine($camion['immatriculation']) ?> — <?= ucfirst($camion['type_marchandise']) ?> (max <?= $camion['tonnage_max'] ?> t)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="champ-formulaire">
                    <label for="id_chauffeur">Chauffeur *</label>
                    <select id="id_chauffeur" name="id_chauffeur" required>
                        <option value="">Selectionner un chauffeur</option>
                        <?php foreach ($listeChauffeurs as $chauffeur): ?>
                        <option value="<?= $chauffeur['id_chauffeur'] ?>"><?= nettoyerChaine($chauffeur['prenom'] . ' ' . $chauffeur['nom']) ?> (<?= nettoyerChaine($chauffeur['matricule_chauffeur']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="champ-formulaire">
                    <label for="tonnage_bascule">Tonnage releve a la bascule (t)</label>
                    <input type="number" id="tonnage_bascule" name="tonnage_bascule" step="0.01" min="0" placeholder="Ex : 31.80">
                </div>

                <div class="champ-formulaire">
                    <label for="niveau_carburant_releve">Niveau de carburant constate (%)</label>
                    <input type="number" id="niveau_carburant_releve" name="niveau_carburant_releve" min="0" max="100" placeholder="Ex : 75">
                </div>

                <div class="champ-formulaire pleine-largeur">
                    <label for="destination">Destination (pour une sortie)</label>
                    <input type="text" id="destination" name="destination" placeholder="Ex : Yaounde - Chantier Olembe">
                </div>

                <div class="champ-formulaire pleine-largeur">
                    <label for="observation">Observation</label>
                    <textarea id="observation" name="observation" rows="3" placeholder="Remarque eventuelle (anomalie, retard, etat du camion...)"></textarea>
                </div>
            </div>

            <div style="display:flex; gap:12px; margin-top:8px;">
                <button type="submit" class="bouton bouton-orange">Valider le mouvement</button>
                <a href="index.php?page=mouvements" class="bouton bouton-contour">Annuler</a>
            </div>
        </form>

    </div>
</main>
<?php require __DIR__ . '/../partials/pied.php'; ?>
