/**
 * ============================================================================
 * TADPELE CAM - Script de la carte de suivi GPS (Leaflet + OpenStreetMap)
 * Role : afficher les sites et les camions en mission sur une carte
 *        interactive, et rafraichir automatiquement les positions.
 *
 * Ce script suppose que les variables suivantes existent deja dans la page
 * (injectees par views/carte/suivi.php) :
 *   - window.donneesPositionsInitiales : tableau des dernieres positions GPS
 *   - window.donneesSites              : tableau de tous les sites
 * ============================================================================
 */

document.addEventListener('DOMContentLoaded', function () {

    const conteneurCarte = document.getElementById('carte-leaflet');
    if (!conteneurCarte) {
        return; // On n'est pas sur la page carte, on arrete le script ici
    }

    /**
     * --------------------------------------------------------------------
     * 1. INITIALISATION DE LA CARTE
     * On centre la carte sur le Cameroun (vue d'ensemble du pays) avec un
     * niveau de zoom qui laisse voir plusieurs villes en meme temps.
     * --------------------------------------------------------------------
     */
    const carte = L.map('carte-leaflet').setView([5.5, 11.0], 6.3);

    // Fond de carte OpenStreetMap : gratuit, sans cle API, parfaitement
    // adapte a une demonstration ou un usage en production raisonnable
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 18,
    }).addTo(carte);

    /**
     * --------------------------------------------------------------------
     * 2. ICONES PERSONNALISEES
     * On cree des icones distinctes pour les sites (carre bleu-nuit) et
     * pour les camions (cercle orange anime), plus parlantes que le
     * marqueur Leaflet par defaut.
     * --------------------------------------------------------------------
     */
    function creerIconeSite() {
        return L.divIcon({
            className: '',
            html: '<div style="width:30px;height:30px;background:#0F1B2A;border:3px solid #fff;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.3);display:flex;align-items:center;justify-content:center;font-size:14px;">🏭</div>',
            iconSize: [30, 30],
            iconAnchor: [15, 15],
        });
    }

    function creerIconeCamion() {
        return L.divIcon({
            className: '',
            html: '<div style="width:26px;height:26px;background:#E8893A;border:3px solid #fff;border-radius:50%;box-shadow:0 2px 8px rgba(0,0,0,0.35);display:flex;align-items:center;justify-content:center;font-size:13px;">🚛</div>',
            iconSize: [26, 26],
            iconAnchor: [13, 13],
        });
    }

    // Dictionnaire qui garde une reference vers chaque marqueur de camion
    // affiche, indexe par id_camion. Permet de DEPLACER un marqueur existant
    // plutot que d'en recreer un nouveau a chaque rafraichissement (plus fluide).
    const marqueursCamions = {};

    /**
     * --------------------------------------------------------------------
     * 3. AFFICHAGE DES SITES LOGISTIQUES (marqueurs fixes)
     * --------------------------------------------------------------------
     */
    function afficherSites(listeSites) {
        listeSites.forEach(function (site) {
            const marqueur = L.marker([parseFloat(site.latitude), parseFloat(site.longitude)], {
                icon: creerIconeSite(),
            }).addTo(carte);

            marqueur.bindPopup(
                '<div class="popup-camion-carte">' +
                '<h4>' + echapperHtml(site.nom_site) + '</h4>' +
                '<p>' + echapperHtml(site.ville) + ' — ' + echapperHtml(site.type_site.replace('_', ' ')) + '</p>' +
                '</div>'
            );
        });
    }

    /**
     * --------------------------------------------------------------------
     * 4. AFFICHAGE / MISE A JOUR DES CAMIONS EN MISSION
     * --------------------------------------------------------------------
     */
    function afficherOuMettreAJourCamions(listePositions) {
        // On garde la trace des camions encore presents dans cette mise a
        // jour, pour pouvoir supprimer ceux qui ne sont plus en mission
        const idsCamionsPresents = [];

        listePositions.forEach(function (position) {
            const idCamion = position.id_camion;
            idsCamionsPresents.push(String(idCamion));

            const coordonnees = [parseFloat(position.latitude), parseFloat(position.longitude)];
            const contenuPopup =
                '<div class="popup-camion-carte">' +
                '<h4>' + echapperHtml(position.immatriculation) + '</h4>' +
                '<p>👤 ' + echapperHtml(position.prenom_chauffeur) + ' ' + echapperHtml(position.nom_chauffeur) + '</p>' +
                '<p>📞 ' + echapperHtml(position.telephone_chauffeur) + '</p>' +
                '<p>⚡ ' + parseFloat(position.vitesse_kmh).toFixed(0) + ' km/h</p>' +
                '<p>📦 ' + echapperHtml(position.type_marchandise) + '</p>' +
                '</div>';

            if (marqueursCamions[idCamion]) {
                // Le marqueur existe deja : on le deplace simplement
                marqueursCamions[idCamion].setLatLng(coordonnees);
                marqueursCamions[idCamion].setPopupContent(contenuPopup);
            } else {
                // Nouveau camion en mission : on cree son marqueur
                marqueursCamions[idCamion] = L.marker(coordonnees, { icon: creerIconeCamion() })
                    .addTo(carte)
                    .bindPopup(contenuPopup);
            }
        });

        // On retire de la carte les camions qui ne sont plus en mission
        Object.keys(marqueursCamions).forEach(function (idCamion) {
            if (idsCamionsPresents.indexOf(idCamion) === -1) {
                carte.removeLayer(marqueursCamions[idCamion]);
                delete marqueursCamions[idCamion];
            }
        });
    }

    /**
     * Petite fonction de securite : echappe les caracteres HTML speciaux
     * pour eviter toute injection XSS dans le contenu des popups, qui sont
     * construits dynamiquement en JavaScript a partir de donnees serveur.
     */
    function echapperHtml(texte) {
        const div = document.createElement('div');
        div.textContent = texte || '';
        return div.innerHTML;
    }

    /**
     * --------------------------------------------------------------------
     * 5. CHARGEMENT INITIAL ET RAFRAICHISSEMENT PERIODIQUE
     * --------------------------------------------------------------------
     */
    if (window.donneesSites && window.donneesSites.length > 0) {
        afficherSites(window.donneesSites);
    }

    if (window.donneesPositionsInitiales && window.donneesPositionsInitiales.length > 0) {
        afficherOuMettreAJourCamions(window.donneesPositionsInitiales);
    }

    // Toutes les 8 secondes, on interroge l'API interne pour recuperer les
    // positions les plus recentes (simule un suivi en temps reel)
    function rafraichirPositionsCarte() {
        fetch('index.php?page=api_positions')
            .then(function (reponse) { return reponse.json(); })
            .then(function (donnees) {
                if (donnees.succes) {
                    afficherOuMettreAJourCamions(donnees.positions);
                }
            })
            .catch(function () {
                // Echec silencieux : la carte garde simplement les dernieres
                // positions connues jusqu'au prochain essai
            });
    }
    setInterval(rafraichirPositionsCarte, 8000);

});
