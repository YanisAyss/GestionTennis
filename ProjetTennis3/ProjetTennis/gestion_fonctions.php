<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/database.php';
require_login();

$pageTitle = 'Gestion des Fonctions - TennisClub';
require_once __DIR__ . '/includes/header.php';
$isAdmin = is_admin();

$erreur = null;

try {
    $stmt = $pdo->prepare("SELECT id_fonction, libelle FROM fonction_bureau ORDER BY libelle ASC");
    $stmt->execute();
    $fonctions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $erreur = 'Erreur BDD: ' . $e->getMessage();
}
?>

<?php if ($erreur): ?>
    <div class="message-error"><?php echo htmlspecialchars($erreur); ?></div>
<?php endif; ?>

<?php if ($isAdmin): ?>
<p style="margin-bottom: 15px;"><a href="ajouter_fonction.php" class="button" style="background-color:#007bff;color:white;">+ Ajouter une fonction</a></p>
<?php endif; ?>

<h2>Liste des Fonctions du Bureau</h2>

<?php if (!empty($fonctions)): ?>
    <table border="1" style="width:100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>Fonction</th>
                <?php if ($isAdmin): ?><th>Actions</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($fonctions as $f): ?>
                <tr>
                    <td><?php echo htmlspecialchars($f['libelle']); ?></td>
                    <?php if ($isAdmin): ?>
                    <td>
                        <a href="modifier_fonction.php?id=<?php echo $f['id_fonction']; ?>">Modifier</a> |
                        <a href="supprimer_fonction.php?id=<?php echo $f['id_fonction']; ?>" onclick="return confirm('Confirmer la suppression ?');">Supprimer</a>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Aucune fonction enregistrée.</p>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>