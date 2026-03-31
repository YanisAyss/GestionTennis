<?php
// FICHIER : reinitialiser_mdp.php
require_once 'includes/auth.php';
require_role(['Administrateur']);
// Assurez-vous que ce fichier inclus la connexion PDO
require_once('database.php'); 

$adminId = $_SESSION['admin_id'] ?? null;

$message_success = '';
$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Récupération des données
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!$adminId) {
        $erreurs[] = "Session invalide. Merci de vous reconnecter.";
    }

    // 2. Validation
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $erreurs[] = "Tous les champs sont obligatoires.";
    } elseif ($new_password !== $confirm_password) {
        $erreurs[] = "Le nouveau mot de passe et la confirmation ne correspondent pas.";
    } elseif (strlen($new_password) < 8) { 
        $erreurs[] = "Le nouveau mot de passe doit contenir au moins 8 caractères.";
    }
    
    // 3. Vérification du mot de passe actuel (CORRECTION ICI)
    if (empty($erreurs)) {
        try {
            $stmt = $pdo->prepare("SELECT password_hash FROM Admin WHERE id_admin = ?"); 
            $stmt->execute([$adminId]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            // Vérifier si le mot de passe actuel saisi correspond au hash en BDD
            // On utilise la valeur de la colonne 'password_hash' pour la vérification
            if (!$admin || !password_verify($current_password, $admin['password_hash'])) { 
                $erreurs[] = "Le mot de passe actuel est incorrect.";
            }

        } catch (PDOException $e) {
            // Afficher l'erreur réelle en mode debug (à masquer en prod)
            $erreurs[] = "Erreur de base de données lors de la vérification de l'ancien mot de passe. Détail: " . $e->getMessage();
        }
    }

    // 4. Mise à jour du mot de passe si aucune erreur (CORRECTION ICI)
    if (empty($erreurs)) {
        try {
            // Hashage du nouveau mot de passe
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            // Mise à jour de la colonne 'password_hash'
            $stmt = $pdo->prepare("UPDATE Admin SET password_hash = ? WHERE id_admin = ?");
            $stmt->execute([$hashed_password, $adminId]);

            $message_success = "✅ Mot de passe mis à jour avec succès !";
            // Réinitialiser les champs après succès
            $_POST = [];
            
        } catch (PDOException $e) {
            $erreurs[] = "Erreur SQL lors de la mise à jour : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réinitialiser Mot de Passe - Admin</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <header>
        <h1>Réinitialiser le Mot de Passe Admin</h1>
        <p><a href="dashboard.php">Retour au Tableau de Bord</a> | <a href="logout.php">Déconnexion</a></p>
    </header>

    <main>
        
        <?php if ($message_success): ?>
            <p style="color: green; font-weight: bold;"><?php echo $message_success; ?></p>
        <?php endif; ?>

        <?php if (!empty($erreurs)): ?>
            <div style="border: 1px solid red; padding: 10px; margin-bottom: 20px; background-color: #ffe0e0;">
                <p style="color: red; font-weight: bold;">Erreurs :</p>
                <ul>
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?php echo $erreur; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="reinitialiser_mdp.php">
            
            <label for="current_password">Mot de passe actuel :</label>
            <input type="password" id="current_password" name="current_password" required><br><br>

            <label for="new_password">Nouveau mot de passe (min. 8 caractères) :</label>
            <input type="password" id="new_password" name="new_password" required><br><br>
            
            <label for="confirm_password">Confirmer nouveau mot de passe :</label>
            <input type="password" id="confirm_password" name="confirm_password" required><br><br>
            
            <button type="submit">Changer le Mot de Passe</button>
        </form>
    </main>
</body>
</html>