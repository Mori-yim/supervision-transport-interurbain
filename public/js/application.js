/**
 * ============================================================================
 * TADPELE CAM - Script JavaScript principal
 * Role : interactions transversales de l'application :
 *        - ouverture/fermeture de la sidebar sur mobile
 *        - rafraichissement automatique du badge d'alertes (AJAX)
 *        - petites ameliorations d'experience utilisateur (UX)
 * ============================================================================
 */

// On attend que tout le DOM soit charge avant d'executer le script,
// pour etre sur que tous les elements HTML existent deja
document.addEventListener('DOMContentLoaded', function () {

    /**
     * --------------------------------------------------------------------
     * 1. GESTION DE LA SIDEBAR SUR MOBILE
     * Sur petit ecran, la sidebar est masquee par defaut (voir style.css).
     * On ajoute un bouton "burger" virtuel via un raccourci tactile simple :
     * un clic sur l'entete de la barre superieure bascule la sidebar.
     * --------------------------------------------------------------------
     */
    function creerBoutonMenuMobile() {
        // On ne cree le bouton que si l'ecran est suffisamment petit
        if (window.innerWidth > 1024) {
            return;
        }

        const barreSuperieure = document.querySelector('.barre-superieure');
        if (!barreSuperieure || document.getElementById('boutonMenuMobile')) {
            return; // deja cree, ou pas de barre superieure sur cette page (ex : connexion)
        }

        const boutonMenu = document.createElement('button');
        boutonMenu.id = 'boutonMenuMobile';
        boutonMenu.innerHTML = '☰';
        boutonMenu.setAttribute('aria-label', 'Ouvrir le menu de navigation');
        boutonMenu.style.cssText = 'background:none;border:none;font-size:22px;cursor:pointer;margin-right:14px;color:var(--texte-principal);';

        boutonMenu.addEventListener('click', function () {
            const sidebar = document.getElementById('sidebarPrincipale');
            if (sidebar) {
                sidebar.classList.toggle('ouverte');
            }
        });

        // On insere le bouton tout au debut de la barre superieure
        barreSuperieure.insertBefore(boutonMenu, barreSuperieure.firstChild);
    }
    creerBoutonMenuMobile();

    /**
     * --------------------------------------------------------------------
     * 2. RAFRAICHISSEMENT AUTOMATIQUE DU BADGE D'ALERTES
     * Toutes les 30 secondes, on interroge l'API interne pour savoir s'il
     * y a de nouvelles alertes non lues, et on met a jour le badge dans
     * la sidebar SANS recharger toute la page (experience plus fluide).
     * --------------------------------------------------------------------
     */
    function rafraichirBadgeAlertes() {
        // window.urlBaseApplication est defini dans entete.php si besoin,
        // mais ici on utilise un chemin relatif simple qui fonctionne
        // depuis n'importe quelle page de l'application
        fetch('index.php?page=api_alertes')
            .then(function (reponse) {
                if (!reponse.ok) {
                    throw new Error('Reponse reseau invalide');
                }
                return reponse.json();
            })
            .then(function (donnees) {
                if (donnees.succes) {
                    mettreAJourAffichageBadge(donnees.total_non_lues);
                }
            })
            .catch(function () {
                // En cas d'echec reseau, on ne bloque rien : l'utilisateur
                // verra simplement le badge tel qu'il etait au chargement
            });
    }

    function mettreAJourAffichageBadge(nombreAlertes) {
        let badgeExistant = document.querySelector('.sidebar-lien[href*="page=tableau_bord"] .badge-notif');

        // Si on a des alertes mais pas encore de badge visible, on le cree
        if (nombreAlertes > 0 && !badgeExistant) {
            const lienTableauBord = document.querySelector('.sidebar-lien[href*="page=tableau_bord"]');
            if (lienTableauBord) {
                badgeExistant = document.createElement('span');
                badgeExistant.className = 'badge-notif';
                lienTableauBord.appendChild(badgeExistant);
            }
        }

        if (badgeExistant) {
            if (nombreAlertes > 0) {
                badgeExistant.textContent = nombreAlertes;
                badgeExistant.style.display = 'inline-flex';
            } else {
                badgeExistant.style.display = 'none';
            }
        }
    }

    // Premier appel immediat, puis on programme un rafraichissement periodique
    rafraichirBadgeAlertes();
    setInterval(rafraichirBadgeAlertes, 30000); // 30 000 ms = 30 secondes

    /**
     * --------------------------------------------------------------------
     * 3. CONFIRMATION AVANT ACTIONS SENSIBLES
     * Pour tous les liens marques data-confirmation, on demande une
     * confirmation avant d'executer l'action (ex : suppression).
     * --------------------------------------------------------------------
     */
    document.querySelectorAll('[data-confirmation]').forEach(function (element) {
        element.addEventListener('click', function (evenement) {
            const message = element.getAttribute('data-confirmation') || 'Etes-vous sur ?';
            if (!confirm(message)) {
                evenement.preventDefault();
            }
        });
    });

});
