<?php
// includes/header.php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../database.php';

require_login();

$roles = current_roles();

// Usage: définir $pageTitle avant l'inclusion si souhaité
if (!isset($pageTitle)) {
    $pageTitle = 'Administration - TennisClub';
}

// Déterminer le chemin de base dynamiquement
$basePath = dirname($_SERVER['SCRIPT_NAME']);
// Enlever le dernier slash si présent
$basePath = rtrim($basePath, '/');
// Si c'est le root, vider
if ($basePath === '') {
    $basePath = '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($basePath); ?>/styles.css">
</head>
<body>
<header>
    <h1><?php echo htmlspecialchars($pageTitle); ?></h1>
    <nav style="margin-bottom: 10px;">
        <a href="<?php echo htmlspecialchars($basePath); ?>/dashboard.php">Tableau de bord</a> | 
        <a href="<?php echo htmlspecialchars($basePath); ?>/gestion_licencies.php">Licenciés</a> | 
        <a href="<?php echo htmlspecialchars($basePath); ?>/gestion_personnel.php">Personnel</a> | 
        <a href="<?php echo htmlspecialchars($basePath); ?>/gestion_fonctions.php">Fonctions</a> | 
        <a href="<?php echo htmlspecialchars($basePath); ?>/gestion_mandats.php">Mandats</a>
        <?php if (is_dpo() || is_admin()): ?> | <a href="<?php echo htmlspecialchars($basePath); ?>/historique.php">Historique</a><?php endif; ?>
        <?php if (is_admin()): ?> | <a href="<?php echo htmlspecialchars($basePath); ?>/gestion_roles.php">Rôles</a> | <a href="<?php echo htmlspecialchars($basePath); ?>/ajouter_admin.php">Comptes</a><?php endif; ?>
         | <a href="<?php echo htmlspecialchars($basePath); ?>/logout.php">Déconnexion</a>
    </nav>
</header>
<main>
