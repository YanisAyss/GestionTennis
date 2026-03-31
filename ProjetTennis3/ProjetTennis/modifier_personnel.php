<?php
require_once 'includes/auth.php';
require_role(['Administrateur']);

$pageTitle = 'Modifier Personnel - TennisClub';
require_once 'includes/header.php';
require_once 'includes/personnel_helpers.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: gestion_personnel.php?statut=erreur');
    exit();
}

// Récupérer les informations actuelles
try {
    $stmt = $pdo->prepare("SELECT p.*, l.nom, l.prenom FROM personnel p JOIN Licencie l ON p.fk_id_licencie = l.id_licencie WHERE p.id_personnel = ?");
    $stmt->execute([$id]);
    $pers = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$pers) {
        header('Location: gestion_personnel.php?statut=erreur');
        exit();
    }

    $types = get_type_personnel_for_select($pdo);

} catch (PDOException $e) {
    $erreur = 'Erreur base de données: ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fk_id_type = filter_input(INPUT_POST, 'fk_id_type', FILTER_VALIDATE_INT);
    $date_entree = trim($_POST['date_entree'] ?? null);
    $date_sortie = trim($_POST['date_sortie'] ?? null);
    $remarques = trim($_POST['remarques'] ?? null);
    $actif = isset($_POST['actif']) ? 1 : 0;

    try {
        $sql = "UPDATE personnel SET fk_id_type = ?, date_entree = ?, date_sortie = ?, remarques = ?, actif = ? WHERE id_personnel = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$fk_id_type ?: null, $date_entree ?: null, $date_sortie ?: null, $remarques ?: null, $actif, $id]);
        header('Location: gestion_personnel.php?statut=modif_ok');
        exit();
    } catch (PDOException $e) {
        $erreur = 'Erreur base de données: ' . $e->getMessage();
    }
}
?>

<?php if (!empty($erreur)): ?>
    <div class="message-error"><?php echo htmlspecialchars($erreur); ?></div>
<?php endif; ?>

<h2>Modifier : <?php echo htmlspecialchars($pers['nom'] . ' ' . $pers['prenom']); ?></h2>

<form method="POST" action="modifier_personnel.php?id=<?php echo $id; ?>">
    <div style="margin-bottom:10px;">
        <label for="fk_id_type">Type :</label><br>
        <select name="fk_id_type" id="fk_id_type" style="width:300px;">
            <option value="">-- Aucun --</option>
            <?php foreach ($types as $t): ?>
                <option value="<?php echo $t['id_type']; ?>" <?php echo ($t['id_type'] == $pers['fk_id_type']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($t['libelle']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div style="margin-bottom:10px;">
        <label for="date_entree">Date d'entrée:</label><br>
        <input type="date" name="date_entree" id="date_entree" value="<?php echo htmlspecialchars($pers['date_entree'] ?? ''); ?>" style="width:200px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="date_sortie">Date de sortie (optionnelle):</label><br>
        <input type="date" name="date_sortie" id="date_sortie" value="<?php echo htmlspecialchars($pers['date_sortie'] ?? ''); ?>" style="width:200px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="remarques">Remarques :</label><br>
        <textarea name="remarques" id="remarques" rows="3" style="width:400px;"><?php echo htmlspecialchars($pers['remarques'] ?? ''); ?></textarea>
    </div>

    <div style="margin-bottom:10px;">
        <label>
            <input type="checkbox" name="actif" <?php echo ($pers['actif'] ? 'checked' : ''); ?>> Actif
        </label>
    </div>

    <button type="submit" style="padding:8px 12px; background-color:#007bff; color:white; border:none;">Enregistrer</button>
    <a href="gestion_personnel.php" style="margin-left:10px;">Annuler</a>
</form>

<?php require_once 'includes/footer.php'; ?>
