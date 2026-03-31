<?php
require_once 'includes/auth.php';
require_role(['Administrateur']);

$pageTitle = 'Ajouter Fonction - TennisClub';
require_once 'includes/header.php';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = trim($_POST['libelle'] ?? '');

    if ($libelle === '') {
        $error = 'Le libellé est requis.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM fonction_bureau WHERE libelle = ?");
            $stmt->execute([$libelle]);
            if ($stmt->fetchColumn() > 0) {
                $error = 'Cette fonction existe déjà.';
            } else {
                $stmt2 = $pdo->prepare("INSERT INTO fonction_bureau (libelle) VALUES (?)");
                $stmt2->execute([$libelle]);
                header('Location: gestion_fonctions.php?statut=ajout_ok');
                exit();
            }
        } catch (PDOException $e) {
            $error = 'Erreur BDD : ' . $e->getMessage();
        }
    }
}
?>

<?php if ($error): ?>
    <div class="message-error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<h2>Ajouter une Fonction</h2>
<form method="POST" action="ajouter_fonction.php">
    <div style="margin-bottom: 10px;">
        <label for="libelle">Libellé :</label><br>
        <input type="text" name="libelle" id="libelle" style="width:300px;" required>
    </div>
    <button type="submit" style="padding:8px 12px; background-color:#007bff; color:white; border:none;">Ajouter</button>
    <a href="gestion_fonctions.php" style="margin-left:10px;">Annuler</a>
</form>

<?php require_once 'includes/footer.php'; ?>