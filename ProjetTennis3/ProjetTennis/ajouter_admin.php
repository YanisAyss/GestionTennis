<?php
require_once 'includes/auth.php';
require_role(['Administrateur']);

$pageTitle = 'Créer un compte administrateur';
require_once 'includes/header.php';

$message = null;
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    // Validation
    if (empty($username)) {
        $erreur = 'Le nom d\'utilisateur est requis.';
    } elseif (strlen($username) < 3) {
        $erreur = 'Le nom d\'utilisateur doit contenir au moins 3 caractères.';
    } elseif (empty($password)) {
        $erreur = 'Le mot de passe est requis.';
    } elseif (strlen($password) < 8) {
        $erreur = 'Le mot de passe doit contenir au moins 8 caractères.';
    } elseif ($password !== $confirm_password) {
        $erreur = 'Les mots de passe ne correspondent pas.';
    } else {
        try {
            // Vérifier si le username existe déjà
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM Admin WHERE username = ?');
            $stmt->execute([$username]);
            if ($stmt->fetchColumn() > 0) {
                $erreur = 'Ce nom d\'utilisateur existe déjà.';
            } else {
                // Hasher le mot de passe
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                
                // Insérer le nouvel admin
                $insert = $pdo->prepare('INSERT INTO Admin (username, password_hash) VALUES (?, ?)');
                $insert->execute([$username, $password_hash]);
                
                $message = "✅ Compte créé avec succès pour l'utilisateur <strong>$username</strong>. Vous pouvez maintenant lui attribuer des rôles.";
                
                // Réinitialiser le formulaire
                $username = '';
                $password = '';
                $confirm_password = '';
            }
        } catch (PDOException $e) {
            $erreur = 'Erreur BDD : ' . $e->getMessage();
        }
    }
}

// Récupérer la liste des admins existants
try {
    $admins = $pdo->query('SELECT id_admin, username FROM Admin ORDER BY username ASC')->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $erreur = 'Erreur BDD : ' . $e->getMessage();
    $admins = [];
}
?>

<?php if ($message): ?>
    <div class="message-success"><?php echo $message; ?></div>
    <p style="margin-top: 10px;">
        <a href="gestion_roles.php" class="button" style="background-color: #28a745; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px;">→ Attribuer des rôles maintenant</a>
    </p>
<?php endif; ?>

<?php if ($erreur): ?>
    <div class="message-error"><?php echo htmlspecialchars($erreur); ?></div>
<?php endif; ?>

<h2>Créer un nouveau compte administrateur</h2>
<p style="color: #666; margin-bottom: 20px;">
    ⚠️ <strong>Important :</strong> Après avoir créé le compte, vous devrez lui attribuer des rôles (Administrateur, Lecteur, DPO) via la page <a href="gestion_roles.php">Gestion des rôles</a>.
</p>

<form method="POST" action="ajouter_admin.php" style="max-width: 500px;">
    <div style="margin-bottom: 15px;">
        <label for="username">Nom d'utilisateur <span style="color: red;">*</span></label><br>
        <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($username ?? ''); ?>" required style="width: 100%; padding: 8px;" placeholder="ex: marie_dpo">
        <small style="color: #666;">Minimum 3 caractères</small>
    </div>

    <div style="margin-bottom: 15px;">
        <label for="password">Mot de passe <span style="color: red;">*</span></label><br>
        <input type="password" name="password" id="password" required style="width: 100%; padding: 8px;">
        <small style="color: #666;">Minimum 8 caractères</small>
    </div>

    <div style="margin-bottom: 15px;">
        <label for="confirm_password">Confirmer le mot de passe <span style="color: red;">*</span></label><br>
        <input type="password" name="confirm_password" id="confirm_password" required style="width: 100%; padding: 8px;">
    </div>

    <div style="display: flex; gap: 10px;">
        <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">Créer le compte</button>
        <a href="gestion_roles.php" style="padding: 10px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px;">Annuler</a>
    </div>
</form>

<hr style="margin: 40px 0;">

<h2>Comptes administrateurs existants</h2>
<?php if (!empty($admins)): ?>
<table border="1" style="width: 100%; border-collapse: collapse;">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom d'utilisateur</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($admins as $admin): ?>
        <tr>
            <td><?php echo $admin['id_admin']; ?></td>
            <td><?php echo htmlspecialchars($admin['username']); ?></td>
            <td>
                <a href="gestion_roles.php">Gérer ses rôles</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
    <p>Aucun compte trouvé.</p>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
