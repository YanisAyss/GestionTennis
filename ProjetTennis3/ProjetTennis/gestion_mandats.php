<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/database.php';
require_login();

$pageTitle = 'Gestion des Mandats - TennisClub';
require_once __DIR__ . '/includes/header.php';
require_once 'includes/personnel_helpers.php';
$isAdmin = is_admin();

$erreur = null;

try {
    $current = get_current_bureau($pdo);
    $history = get_mandats_history($pdo, 200);
} catch (PDOException $e) {
    $erreur = 'Erreur BDD: ' . $e->getMessage();
}
?>

<?php if ($erreur): ?>
    <div class="message-error"><?php echo htmlspecialchars($erreur); ?></div>
<?php endif; ?>

<?php if ($isAdmin): ?>
<p style="margin-bottom:15px;"><a href="ajouter_mandat.php" class="button" style="background-color:#007bff;color:white;">+ Attribuer un mandat</a></p>
<?php endif; ?>

<h2>Bureau actuel</h2>
<?php if (!empty($current)): ?>
    <table border="1" style="width:100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>Fonction</th>
                <th>Nom</th>
                <th>Début</th>
                <?php if ($isAdmin): ?><th>Actions</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($current as $m): ?>
                <tr>
                    <td><?php echo htmlspecialchars($m['libelle_fonction']); ?></td>
                    <td><?php echo htmlspecialchars($m['nom'] . ' ' . $m['prenom']); ?></td>
                    <td><?php echo htmlspecialchars($m['date_debut']); ?></td>
                    <?php if ($isAdmin): ?>
                    <td>
                        <a href="modifier_mandat.php?id=<?php echo $m['id_mandat']; ?>">Modifier</a>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Pas de mandat en cours.</p>
<?php endif; ?>

<hr style="margin: 20px 0;">

<h2>Historique des mandats</h2>
<?php if (!empty($history)): ?>
    <table border="1" style="width:100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>Période</th>
                <th>Fonction</th>
                <th>Nom</th>
                <?php if ($isAdmin): ?><th>Actions</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($history as $h): ?>
            <tr>
                <td><?php echo htmlspecialchars($h['date_debut'] . ' → ' . $h['date_fin']); ?></td>
                <td><?php echo htmlspecialchars($h['libelle_fonction']); ?></td>
                <td><?php echo htmlspecialchars($h['nom'] . ' ' . $h['prenom']); ?></td>
                <?php if ($isAdmin): ?><td><a href="modifier_mandat.php?id=<?php echo $h['id_mandat']; ?>">Modifier</a></td><?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Aucun mandat historique enregistré.</p>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>