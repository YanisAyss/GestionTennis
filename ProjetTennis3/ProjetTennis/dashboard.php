<?php
// FICHIER : dashboard.php
require_once 'includes/auth.php';
require_login();
require_once('database.php'); 
$isAdmin = is_admin();
$isDpo = is_dpo();
$roles = current_roles();

// ----------------------------------------------------
// 2. RÉCUPÉRATION DES STATISTIQUES (NOUVEAU BLOC)
// ----------------------------------------------------
$total_licencies = 0;
$total_formules = 0;
$total_inscriptions = 0;

try {
    // Stat 1 : Total Licenciés
    $stmt_licencies = $pdo->prepare("SELECT COUNT(*) FROM Licencie");
    $stmt_licencies->execute();
    $total_licencies = $stmt_licencies->fetchColumn();

    // Stat 2 : Total Formules
    $stmt_formules = $pdo->prepare("SELECT COUNT(*) FROM Formule");
    $stmt_formules->execute();
    $total_formules = $stmt_formules->fetchColumn();

    // Stat 3 : Total Inscriptions (dans la table qui lie Licencie et Formule)
    $stmt_inscriptions = $pdo->prepare("SELECT COUNT(*) FROM Inscription"); 
    $stmt_inscriptions->execute();
    $total_inscriptions = $stmt_inscriptions->fetchColumn();

} catch (PDOException $e) {
    // En cas d'erreur BDD, on met 0 et on pourrait loguer l'erreur
    error_log("Erreur de statistiques : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de Bord - TennisClub Admin</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <header>
        <h1>Bienvenue !</h1>
        <p>Rôles actifs : <?php echo htmlspecialchars(implode(', ', $roles)); ?></p>
        <p>
            <a href="reinitialiser_mdp.php">🔐 Changer Mot de Passe</a> | 
            <a href="logout.php">Déconnexion</a>
        </p>
    </header>

    <main>
        <h2>Vue d'ensemble</h2>
        <p>C'est ici que tu vas gérer les Licenciés, les Formules et les Inscriptions.</p>

        <div style="display: flex; gap: 20px; margin-bottom: 30px; padding: 15px; border: 1px solid #ccc; border-radius: 8px;">
            <div style="flex: 1; text-align: center; padding: 10px; background-color: #f8f9fa;">
                <h3 style="margin-top: 0;">🎾 Licenciés Actifs</h3>
                <p style="font-size: 2em; font-weight: bold; color: #007bff;"><?php echo $total_licencies; ?></p>
            </div>
            <div style="flex: 1; text-align: center; padding: 10px; background-color: #f8f9fa;">
                <h3 style="margin-top: 0;">📄 Formules Dispos.</h3>
                <p style="font-size: 2em; font-weight: bold; color: #28a745;"><?php echo $total_formules; ?></p>
            </div>
            <div style="flex: 1; text-align: center; padding: 10px; background-color: #f8f9fa;">
                <h3 style="margin-top: 0;">✍️ Inscriptions Total</h3>
                <p style="font-size: 2em; font-weight: bold; color: #ffc107;"><?php echo $total_inscriptions; ?></p>
            </div>
        </div>
        <h2>Gestion des Modules</h2>
        <ul>
            <li><a href="gestion_licencies.php">Gestion des Licenciés </a></li>
            <li><a href="gestion_formules.php">Gestion des Formules </a></li>
            <li><a href="gestion_inscriptions.php">Gestion des Inscriptions </a></li>
            <li><a href="gestion_personnel.php">Gestion du Personnel</a></li>
            <li><a href="gestion_fonctions.php">Gestion des Fonctions du Bureau</a></li>
            <li><a href="gestion_mandats.php">Gestion des Mandats</a></li>
            <?php if ($isDpo || $isAdmin): ?>
            <li><a href="historique.php">Historique (RGPD)</a></li>
            <?php endif; ?>
            <?php if ($isAdmin): ?>
            <li><a href="gestion_roles.php">Gestion des rôles</a></li>
            <li><a href="ajouter_admin.php">Créer des comptes admin</a></li>
            <?php endif; ?>
        </ul>

        <p style="margin-top: 50px; font-size: 0.9em; border-top: 1px solid #eee; padding-top: 15px;">
            <a href="politique_confidentialite.php">Politique de Confidentialité (RGPD)</a> - Conformité légale
        </p>
    </main>
</body>
</html>