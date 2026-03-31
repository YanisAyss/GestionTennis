<?php
require_once 'includes/auth.php';
require_role(['Administrateur']);

$pageTitle = 'Attribuer Mandat - TennisClub';
require_once 'includes/header.php';
require_once 'includes/personnel_helpers.php';

$error = null;

// Récupérer les listes
try {
    $stmt = $pdo->prepare("SELECT id_licencie, nom, prenom FROM Licencie ORDER BY nom ASC, prenom ASC");
    $stmt->execute();
    $licencies = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt2 = $pdo->prepare("SELECT id_fonction, libelle FROM fonction_bureau ORDER BY libelle ASC");
    $stmt2->execute();
    $fonctions = $stmt2->fetchAll(PDO::FETCH_ASSOC);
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
            // Si fonction = Président, vérifier conflit
            if (check_president_conflict($pdo, $fk_id_fonction, $date_debut, $date_fin)) {
                $error = 'Conflit : un mandat de Président chevauche déjà cette période.';
            } else {
                $stmt = $pdo->prepare("INSERT INTO mandat_bureau (fk_id_licencie, fk_id_fonction, date_debut, date_fin) VALUES (?, ?, ?, ?)");
                $stmt->execute([$fk_id_licencie, $fk_id_fonction, $date_debut, $date_fin ?: null]);
                header('Location: gestion_mandats.php?statut=ajout_ok');
                exit();
            }
        } catch (PDOException $e) {
            $error = 'Erreur BDD: ' . $e->getMessage();
        }
    }
}
?>

<?php if ($error): ?>
    <div class="message-error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<h2>Attribuer un mandat</h2>

<form method="POST" action="ajouter_mandat.php">
    <div style="margin-bottom:10px;">
        <label for="fk_id_licencie">Licencié :</label><br>
        <select name="fk_id_licencie" id="fk_id_licencie" required style="width:320px;">
            <option value="">-- Sélectionner --</option>
            <?php foreach ($licencies as $l): ?>
                <option value="<?php echo $l['id_licencie']; ?>"><?php echo htmlspecialchars($l['nom'] . ' ' . $l['prenom']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div style="margin-bottom:10px;">
        <label for="fk_id_fonction">Fonction :</label><br>
        <select name="fk_id_fonction" id="fk_id_fonction" required style="width:320px;">
            <option value="">-- Sélectionner --</option>
            <?php foreach ($fonctions as $f): ?>
                <option value="<?php echo $f['id_fonction']; ?>"><?php echo htmlspecialchars($f['libelle']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div style="margin-bottom:10px;">
        <label for="date_debut">Date de début :</label><br>
        <input type="date" name="date_debut" id="date_debut" required style="width: 180px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="date_fin">Date de fin (optionnelle) :</label><br>
        <input type="date" name="date_fin" id="date_fin" style="width: 180px;">
    </div>

    <button type="submit" style="padding:8px 12px; background-color:#007bff;color:white;border:none;">Attribuer</button>
    <a href="gestion_mandats.php" style="margin-left:10px;">Annuler</a>
</form>

<?php require_once 'includes/footer.php'; ?>