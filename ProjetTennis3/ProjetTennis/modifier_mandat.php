<?php
require_once 'includes/auth.php';
require_role(['Administrateur']);

$pageTitle = 'Modifier Mandat - TennisClub';
require_once 'includes/header.php';
require_once 'includes/personnel_helpers.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: gestion_mandats.php?statut=erreur');
    exit();
}

try {
    $stmt = $pdo->prepare("SELECT * FROM mandat_bureau WHERE id_mandat = ?");
    $stmt->execute([$id]);
    $mandat = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$mandat) {
        header('Location: gestion_mandats.php?statut=erreur');
        exit();
    }

    $stmt2 = $pdo->prepare("SELECT id_licencie, nom, prenom FROM Licencie ORDER BY nom ASC, prenom ASC");
    $stmt2->execute();
    $licencies = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    $stmt3 = $pdo->prepare("SELECT id_fonction, libelle FROM fonction_bureau ORDER BY libelle ASC");
    $stmt3->execute();
    $fonctions = $stmt3->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error = 'Erreur BDD: ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fk_id_licencie = filter_input(INPUT_POST, 'fk_id_licencie', FILTER_VALIDATE_INT);
    $fk_id_fonction = filter_input(INPUT_POST, 'fk_id_fonction', FILTER_VALIDATE_INT);
    $date_debut = trim($_POST['date_debut'] ?? '');
    $date_fin = trim($_POST['date_fin'] ?? null);

    if (!$fk_id_licencie || !$fk_id_fonction || !$date_debut) {
        $error = 'Licencié, Fonction et Date de début sont requis.';
    } else {
        try {
            if (check_president_conflict($pdo, $fk_id_fonction, $date_debut, $date_fin, $id)) {
                $error = 'Conflit : un mandat de Président chevauche déjà cette période.';
            } else {
                $stmt = $pdo->prepare("UPDATE mandat_bureau SET fk_id_licencie = ?, fk_id_fonction = ?, date_debut = ?, date_fin = ? WHERE id_mandat = ?");
                $stmt->execute([$fk_id_licencie, $fk_id_fonction, $date_debut, $date_fin ?: null, $id]);
                header('Location: gestion_mandats.php?statut=modif_ok');
                exit();
            }
        } catch (PDOException $e) {
            $error = 'Erreur BDD: ' . $e->getMessage();
        }
    }
}
?>

<?php if (!empty($error)): ?>
    <div class="message-error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<h2>Modifier mandat</h2>

<form method="POST" action="modifier_mandat.php?id=<?php echo $id; ?>">
    <div style="margin-bottom:10px;">
        <label for="fk_id_licencie">Licencié :</label><br>
        <select name="fk_id_licencie" id="fk_id_licencie" required style="width:320px;">
            <?php foreach ($licencies as $l): ?>
                <option value="<?php echo $l['id_licencie']; ?>" <?php echo ($l['id_licencie'] == $mandat['fk_id_licencie'] ? 'selected' : ''); ?>><?php echo htmlspecialchars($l['nom'] . ' ' . $l['prenom']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div style="margin-bottom:10px;">
        <label for="fk_id_fonction">Fonction :</label><br>
        <select name="fk_id_fonction" id="fk_id_fonction" required style="width:320px;">
            <?php foreach ($fonctions as $f): ?>
                <option value="<?php echo $f['id_fonction']; ?>" <?php echo ($f['id_fonction'] == $mandat['fk_id_fonction'] ? 'selected' : ''); ?>><?php echo htmlspecialchars($f['libelle']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div style="margin-bottom:10px;">
        <label for="date_debut">Date de début :</label><br>
        <input type="date" name="date_debut" id="date_debut" value="<?php echo htmlspecialchars($mandat['date_debut']); ?>" required style="width:180px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="date_fin">Date de fin (optionnelle) :</label><br>
        <input type="date" name="date_fin" id="date_fin" value="<?php echo htmlspecialchars($mandat['date_fin']); ?>" style="width:180px;">
    </div>

    <button type="submit" style="padding:8px 12px; background-color:#007bff;color:white;border:none;">Enregistrer</button>
    <a href="gestion_mandats.php" style="margin-left:10px;">Annuler</a>
</form>

<?php require_once 'includes/footer.php'; ?>