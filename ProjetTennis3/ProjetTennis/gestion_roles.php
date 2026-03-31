<?php
require_once 'includes/auth.php';
require_role(['Administrateur']);

$pageTitle = 'Gestion des rôles';
require_once 'includes/header.php';

$message = null;
$erreur = null;

try {
    $admins = $pdo->query("SELECT id_admin, username FROM Admin ORDER BY username ASC")->fetchAll(PDO::FETCH_ASSOC);
    $roles = $pdo->query("SELECT id_role, libelle_role FROM role ORDER BY libelle_role ASC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $erreur = 'Erreur BDD : ' . $e->getMessage();
    $admins = [];
    $roles = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$erreur) {
    $action = $_POST['action'] ?? '';
    if ($action === 'assign') {
        $adminId = filter_input(INPUT_POST, 'admin_id', FILTER_VALIDATE_INT);
        $roleId = filter_input(INPUT_POST, 'role_id', FILTER_VALIDATE_INT);
        if (!$adminId || !$roleId) {
            $erreur = 'Admin et rôle sont requis.';
        } else {
            try {
                $stmt = $pdo->prepare('SELECT COUNT(*) FROM admin_role WHERE fk_id_admin = ? AND fk_id_role = ?');
                $stmt->execute([$adminId, $roleId]);
                if ($stmt->fetchColumn() > 0) {
                    $message = 'Association déjà existante.';
                } else {
                    $insert = $pdo->prepare('INSERT INTO admin_role (fk_id_admin, fk_id_role) VALUES (?, ?)');
                    $insert->execute([$adminId, $roleId]);
                    $message = 'Rôle attribué.';
                }
            } catch (PDOException $e) {
                $erreur = 'Erreur BDD : ' . $e->getMessage();
            }
        }
    }

    if ($action === 'revoke') {
        $adminId = filter_input(INPUT_POST, 'admin_id', FILTER_VALIDATE_INT);
        $roleId = filter_input(INPUT_POST, 'role_id', FILTER_VALIDATE_INT);
        if ($adminId && $roleId) {
            try {
                $del = $pdo->prepare('DELETE FROM admin_role WHERE fk_id_admin = ? AND fk_id_role = ?');
                $del->execute([$adminId, $roleId]);
                $message = 'Rôle retiré.';
            } catch (PDOException $e) {
                $erreur = 'Erreur BDD : ' . $e->getMessage();
            }
        } else {
            $erreur = 'Paramètres manquants pour le retrait du rôle.';
        }
    }
}

// Rafraîchir les affectations
try {
    $assignations = $pdo->query('SELECT ar.fk_id_admin, ar.fk_id_role, a.username, r.libelle_role AS role_nom FROM admin_role ar JOIN Admin a ON ar.fk_id_admin = a.id_admin JOIN role r ON ar.fk_id_role = r.id_role ORDER BY a.username ASC, r.libelle_role ASC')->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $erreur = 'Erreur BDD : ' . $e->getMessage();
    $assignations = [];
}
?>

<?php if ($message): ?>
    <div class="message-success"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>
<?php if ($erreur): ?>
    <div class="message-error"><?php echo htmlspecialchars($erreur); ?></div>
<?php endif; ?>

<h2>Attribuer un rôle</h2>
<form method="POST" action="gestion_roles.php" style="display:flex; gap:10px; align-items: center; flex-wrap: wrap;">
    <input type="hidden" name="action" value="assign">
    <label for="admin_id">Admin :</label>
    <select name="admin_id" id="admin_id" required>
        <option value="">-- Choisir --</option>
        <?php foreach ($admins as $admin): ?>
            <option value="<?php echo $admin['id_admin']; ?>"><?php echo htmlspecialchars($admin['username']); ?></option>
        <?php endforeach; ?>
    </select>
    <label for="role_id">Rôle :</label>
    <select name="role_id" id="role_id" required>
        <option value="">-- Choisir --</option>
        <?php foreach ($roles as $role): ?>
            <option value="<?php echo $role['id_role']; ?>"><?php echo htmlspecialchars($role['libelle_role']); ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Attribuer</button>
</form>

<h2>Rôles attribués</h2>
<?php if (!empty($assignations)): ?>
<table border="1" style="width:100%; border-collapse: collapse; margin-top:10px;">
    <thead>
        <tr>
            <th>Admin</th>
            <th>Rôle</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($assignations as $assign): ?>
            <tr>
                <td><?php echo htmlspecialchars($assign['username']); ?></td>
                <td><?php echo htmlspecialchars($assign['role_nom']); ?></td>
                <td>
                    <form method="POST" action="gestion_roles.php" style="margin:0;">
                        <input type="hidden" name="action" value="revoke">
                        <input type="hidden" name="admin_id" value="<?php echo $assign['fk_id_admin']; ?>">
                        <input type="hidden" name="role_id" value="<?php echo $assign['fk_id_role']; ?>">
                        <button type="submit" onclick="return confirm('Retirer ce rôle ?');">Retirer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
    <p>Aucune affectation pour le moment.</p>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
