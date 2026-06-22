<?php
/**
 * ============================================================================
 * Fichier : views/partials/entete.php
 * Role    : Debut commun de toutes les pages HTML (balises meta, CSS, etc.)
 *           La variable $titrePage doit etre definie AVANT d'inclure ce fichier.
 * ============================================================================
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($titrePage) ? nettoyerChaine($titrePage) . ' - ' : '' ?>TADPELE CAM</title>
    <meta name="description" content="TADPELE CAM - Plateforme de supervision du transport interurbain de ciment et carburant au Cameroun">

    <!-- Feuille de style principale de l'application -->
    <link rel="stylesheet" href="<?= URL_BASE ?>/public/css/style.css">

    <!-- Police favicon simple -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect width=%22100%22 height=%22100%22 rx=%2220%22 fill=%22%23E8893A%22/><text x=%2250%22 y=%2266%22 font-size=%2250%22 font-family=%22Arial%22 font-weight=%22bold%22 text-anchor=%22middle%22 fill=%22%230F1B2A%22>T</text></svg>">
</head>
<body>
