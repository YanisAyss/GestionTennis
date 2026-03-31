<?php
// FICHIER : gestion_personnel.php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/database.php';
require_login();

$pageTitle = 'Gestion du Personnel - TennisClub';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/personnel_helpers.php';

$isAdmin = is_admin();

$erreur_bdd = null;

try {
    // Récupération liste du personnel
    $sql = "SELECT p.id_personnel, p.fk_id_licencie, p.fk_id_type, p.date_entree, p.date_sortie, p.actif,
                   l.nom, l.prenom, tp.libelle AS libelle_type_personnel
            FROM personnel p
            JOIN Licencie l ON p.fk_id_licencie = l.id_licencie
            LEFT JOIN type_personnel tp ON p.fk_id_type = tp.id_type
            ORDER BY l.nom ASC, l.prenom ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $personnel = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Récupération des licenciés disponibles pour l'ajout
    $stmt2 = $pdo->prepare("SELECT id_licencie, nom, prenom FROM Licencie WHERE id_licencie NOT IN (SELECT fk_id_licencie FROM personnel) ORDER BY nom ASC, prenom ASC");
    $stmt2->execute();
    $licencies_disponibles = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    // Récupération des types
    $stmt3 = $pdo->prepare("SELECT id_type, libelle FROM type_personnel ORDER BY libelle ASC");
    $stmt3->execute();
    $types = $stmt3->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $erreur_bdd = 'Erreur base de données: ' . $e->getMessage();
}
?>

<?php if ($isAdmin): ?>
<div style="margin-bottom: 15px;">
    <a href="ajouter_personnel.php" class="button" style="background-color: #007bff; color:white;">+ Ajouter un personnel (depuis un licencié)</a>
</div>
<?php endif; ?>

<?php if (isset($_GET['statut'])): ?>
    <?php if ($_GET['statut'] === 'ajout_ok'): ?>
        <div class="message-success">✅ Personnel ajouté avec succès.</div>
    <?php elseif ($_GET['statut'] === 'modif_ok'): ?>
        <div class="message-success">✅ Modification enregistrée.</div>
    <?php elseif ($_GET['statut'] === 'toggle_ok'): ?>
        <div class="message-success">✅ État changé.</div>
    <?php elseif ($_GET['statut'] === 'erreur'): ?>
        <div class="message-error">❌ Une erreur est survenue.</div>
    <?php endif; ?>
<?php endif; ?>

<?php if ($erreur_bdd): ?>
    <p style="color: red;"><?php echo htmlspecialchars($erreur_bdd); ?></p>
<?php endif; ?>

<h2>Liste du Personnel</h2>

<?php if (!empty($personnel)): ?>
    <table border="1" style="width:100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Type</th>
                <th>Date d'entrée</th>
                <th>Actif</th>
                <?php if ($isAdmin): ?><th>Actions</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($personnel as $p): ?>
                <tr>
                    <td><?php echo htmlspecialchars($p['nom'] . ' ' . $p['prenom']); ?></td>
                    <td><?php echo htmlspecialchars($p['libelle_type_personnel'] ?? '—'); ?></td>
                    <td><?php echo htmlspecialchars($p['date_entree'] ?? '—'); ?></td>
                    <td><?php echo ($p['actif'] ? 'Oui' : 'Non'); ?></td>
                    <?php if ($isAdmin): ?>
                    <td>
                        <a href="modifier_personnel.php?id=<?php echo $p['id_personnel']; ?>">Modifier</a> |
                        <a href="toggle_personnel.php?id=<?php echo $p['id_personnel']; ?>" onclick="return confirm('Confirmer le changement d\'état?');"><?php echo ($p['actif'] ? 'Désactiver' : 'Activer'); ?></a>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Aucun personnel enregistré.</p>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
