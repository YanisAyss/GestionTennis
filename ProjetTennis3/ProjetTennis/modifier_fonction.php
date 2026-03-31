<?php
require_once 'includes/auth.php';
require_role(['Administrateur']);

$pageTitle = 'Modifier Fonction - TennisClub';
require_once 'includes/header.php';
$error = null;

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: gestion_fonctions.php?statut=erreur');
    exit();
}

try {
    $stmt = $pdo->prepare("SELECT * FROM fonction_bureau WHERE id_fonction = ?");
    $stmt->execute([$id]);
    $f = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$f) {
        header('Location: gestion_fonctions.php?statut=erreur');
        exit();
    }
} catch (PDOException $e) {
    $error = 'Erreur BDD : ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = trim($_POST['libelle'] ?? '');
    if ($libelle === '') {
        $error = 'Le libellé est requis.';
    } else {
        try {
            $stmt2 = $pdo->prepare("UPDATE fonction_bureau SET libelle = ? WHERE id_fonction = ?");
            $stmt2->execute([$libelle, $id]);
            header('Location: gestion_fonctions.php?statut=modif_ok');
            exit();
        } catch (PDOException $e) {
            $error = 'Erreur BDD : ' . $e->getMessage();
        }
    }
}
?>

<?php if ($error): ?>
    <div class="message-error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<h2>Modifier la fonction</h2>
<form method="POST" action="modifier_fonction.php?id=<?php echo $id; ?>">
    <div style="margin-bottom:10px;">
        <label for="libelle">Libellé :</label><br>
        <input type="text" name="libelle" id="libelle" value="<?php echo htmlspecialchars($f['libelle']); ?>" style="width:300px;" required>
    </div>
    <button type="submit" style="padding:8px 12px; background-color:#007bff;color:white;border:none;">Enregistrer</button>
    <a href="gestion_fonctions.php" style="margin-left:10px;">Annuler</a>
</form>

<?php require_once 'includes/footer.php'; ?>