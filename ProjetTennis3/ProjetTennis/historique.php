<?php
require_once 'includes/auth.php';
require_role(['Administrateur', 'DPO']);

$pageTitle = 'Historique des licenciés supprimés';
require_once 'includes/header.php';

$erreur = null;
$historique = [];

try {
    $stmt = $pdo->prepare("SELECT id_licencie, numero_licence, nom, prenom, email, adresse, date_naissance, date_adhesion, date_suppression, motif_suppression FROM historique ORDER BY date_suppression DESC");
    $stmt->execute();
    $historique = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $erreur = 'Erreur BDD : ' . $e->getMessage();
}
?>

<?php if ($erreur): ?>
    <div class="message-error"><?php echo htmlspecialchars($erreur); ?></div>
<?php endif; ?>

<h2>Licenciés supprimés (RGPD)</h2>
<p>Cette page est réservée aux rôles DPO ou Administrateur.</p>

<?php if (!empty($historique)): ?>
<table border="1" style="width:100%; border-collapse: collapse;">
    <thead>
        <tr>
            <th>N° Licence</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Adresse</th>
            <th>Date de naissance</th>
            <th>Date d'adhésion</th>
            <th>Date de suppression</th>
            <th>Motif</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($historique as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['numero_licence']); ?></td>
                <td><?php echo htmlspecialchars($row['nom']); ?></td>
                <td><?php echo htmlspecialchars($row['prenom']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['adresse']); ?></td>
                <td><?php echo htmlspecialchars($row['date_naissance']); ?></td>
                <td><?php echo htmlspecialchars($row['date_adhesion']); ?></td>
                <td><?php echo htmlspecialchars($row['date_suppression']); ?></td>
                <td><?php echo htmlspecialchars($row['motif_suppression']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
    <p>Aucun licencié supprimé enregistré.</p>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
