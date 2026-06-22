<?php
/**
 * ============================================================================
 * Fichier : views/404.php
 * Role    : Page affichee lorsque la route demandee n'existe pas dans la
 *           table de routage de index.php.
 * ============================================================================
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page introuvable - TADPELE CAM</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body style="background-color:var(--bleu-nuit); display:flex; align-items:center; justify-content:center; min-height:100vh; text-align:center;">
    <div>
        <div style="font-family:var(--police-titres); font-size:90px; font-weight:700; color:var(--orange-route);">404</div>
        <h1 style="color:#F5F3EE; margin-bottom:10px;">Page introuvable</h1>
        <p style="color:#A9B7C6; margin-bottom:28px;">La page que vous recherchez n'existe pas ou a ete deplacee.</p>
        <a href="index.php?page=tableau_bord" class="bouton bouton-orange">Retour au tableau de bord</a>
    </div>
</body>
</html>
