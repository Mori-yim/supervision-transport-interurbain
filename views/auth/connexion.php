<?php
/**
 * ============================================================================
 * Fichier : views/auth/connexion.php
 * Role    : Formulaire de connexion, point d'entree visuel de l'application.
 *           Les variables $messageErreur sont fournies par AuthControleur.php
 * ============================================================================
 */
$titrePage = 'Connexion';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= nettoyerChaine($titrePage) ?> - TADPELE CAM</title>
    <link rel="stylesheet" href="<?= URL_BASE ?>/public/css/style.css">
</head>
<body>

<div class="page-connexion">

    <!-- ===================== Zone gauche : formulaire ===================== -->
    <div class="connexion-formulaire-zone">
        <div class="connexion-logo">
            <div class="connexion-logo-icone">TC</div>
            <div class="connexion-logo-texte">TADPELE<span>CAM</span></div>
        </div>

        <h1 class="connexion-titre">Bienvenue sur votre espace</h1>
        <p class="connexion-sous-titre">Connectez-vous pour piloter vos sites, vos camions et vos chauffeurs en temps reel.</p>

        <?php if (!empty($messageErreur)): ?>
            <div class="message-erreur"><?= nettoyerChaine($messageErreur) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['motif']) && $_GET['motif'] === 'session_expiree'): ?>
            <div class="message-erreur">Votre session a expire par inactivite. Veuillez vous reconnecter.</div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=connexion" novalidate>
            <!-- Jeton anti-CSRF, invisible pour l'utilisateur mais verifie cote serveur -->
            <input type="hidden" name="jeton_csrf" value="<?= genererJetonCSRF() ?>">

            <div class="groupe-champ">
                <label for="champ-email">Adresse email</label>
                <input type="email" id="champ-email" name="email" placeholder="vous@tadpele.cm" required autofocus
                       value="<?= nettoyerChaine($_POST['email'] ?? '') ?>">
            </div>

            <div class="groupe-champ">
                <label for="champ-mdp">Mot de passe</label>
                <input type="password" id="champ-mdp" name="mot_de_passe" placeholder="••••••••" required>
            </div>

            <button type="submit" class="bouton-principal">Se connecter</button>
        </form>

        <div class="connexion-comptes-demo">
            <strong>Comptes de demonstration</strong><br>
            Admin : admin@tadpele.cm<br>
            Chef de site : chef.bonaberi@tadpele.cm<br>
            Partenaire : partenaire@bgfibank.cm<br>
            Mot de passe commun : Tadpele2026!
        </div>
    </div>

    <!-- ===================== Zone droite : illustration ===================== -->
    <div class="connexion-illustration">
        <div class="badge-stat-flottante">
            <div>
                <div class="chiffre">3</div>
                <div class="libelle">Sites actifs</div>
            </div>
        </div>
        <div class="badge-stat-flottante">
            <div>
                <div class="chiffre">24/7</div>
                <div class="libelle">Supervision continue</div>
            </div>
        </div>

        <div class="connexion-illustration-contenu">
            <h2>La reference du transport interurbain au Cameroun</h2>
            <p>Controle des entrees/sorties, geolocalisation des chauffeurs, videosurveillance des sites et pesee a la bascule, reunis dans une seule plateforme.</p>
        </div>
    </div>

</div>

</body>
</html>
