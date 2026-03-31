<?php
session_start();
require_once('database.php');

$erreur = '';

if (isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === TRUE) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username_saisi = htmlspecialchars($_POST['username']);
    $password_saisi = $_POST['password'];

    try {
        $stmt = $pdo->prepare("SELECT id_admin, username, password_hash FROM Admin WHERE username = ?");
        $stmt->execute([$username_saisi]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password_saisi, $admin['password_hash'])) {
            $roles_stmt = $pdo->prepare(
                "SELECT r.libelle_role
                 FROM admin_role ar
                 JOIN role r ON r.id_role = ar.fk_id_role
                 WHERE ar.fk_id_admin = ?"
            );
            $roles_stmt->execute([$admin['id_admin']]);
            $roles = $roles_stmt->fetchAll(PDO::FETCH_COLUMN);

            $_SESSION['admin_logged'] = TRUE;
            $_SESSION['admin_id'] = $admin['id_admin'];
            $_SESSION['roles'] = $roles ?: [];

            header("Location: dashboard.php");
            exit();
        } else {
            $erreur = "Identifiant ou mot de passe incorrect.";
        }

    } catch (PDOException $e) {
        $erreur = "Une erreur de base de données est survenue.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Administrateur</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <div class="login-container">
        <h1>Connexion Espace Admin</h1>
        
        <?php if ($erreur): ?>
            <div class="login-error">
                <?php echo $erreur; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="username">Identifiant</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit">Connexion</button>
        </form>
    </div>
</body>
</html>