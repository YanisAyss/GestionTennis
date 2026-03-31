<?php
require_once 'includes/auth.php';
require_role(['Administrateur']);

$pageTitle = 'Ajouter un Personnel - TennisClub';
require_once 'includes/header.php';
require_once 'includes/personnel_helpers.php';

$erreur = null;
$success = false;

// Récupérer les licenciés non encore présent dans personnel
$licencies = get_licencies_for_select($pdo);
$types = get_type_personnel_for_select($pdo); // utiliser la table type_personnel si présente

// Si aucun licencié disponible, proposer message
$stmt = $pdo->prepare("SELECT id_licencie FROM Licencie WHERE id_licencie NOT IN (SELECT fk_id_licencie FROM personnel) LIMIT 1");
$stmt->execute();
$exist_dispo = $stmt->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fk_id_licencie = filter_input(INPUT_POST, 'fk_id_licencie', FILTER_VALIDATE_INT);
    $fk_id_type = filter_input(INPUT_POST, 'fk_id_type', FILTER_VALIDATE_INT);
    $date_entree = trim($_POST['date_entree'] ?? null);
    $remarques = trim($_POST['remarques'] ?? null);

    if (!$fk_id_licencie) {
        $erreur = 'Veuillez sélectionner un licencié.';
    } else {
        try {
            // Vérifier si déjà présent
            $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM personnel WHERE fk_id_licencie = ?");
            $stmt_check->execute([$fk_id_licencie]);
            if ($stmt_check->fetchColumn() > 0) {
                $erreur = 'Ce licencié est déjà enregistré comme personnel.';
            } else {
                $sql = "INSERT INTO personnel (fk_id_licencie, fk_id_type, date_entree, actif, remarques) VALUES (?, ?, ?, 1, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$fk_id_licencie, $fk_id_type ?: null, $date_entree ?: null, $remarques ?: null]);
                $success = true;
                header('Location: gestion_personnel.php?statut=ajout_ok');
                exit();
            }
        } catch (PDOException $e) {
            $erreur = 'Erreur base de données: ' . $e->getMessage();
        }
    }
}
?>

<?php if ($erreur): ?>
    <div class="message-error"><?php echo htmlspecialchars($erreur); ?></div>
<?php endif; ?>

<h2>Ajouter un Personnel à partir d'un Licencié</h2>

<form method="POST" action="ajouter_personnel.php">
    <div style="margin-bottom:10px;">
        <label for="fk_id_licencie">Licencié :</label><br>
        <select name="fk_id_licencie" id="fk_id_licencie" required style="width: 300px;">
            <option value="">-- Sélectionner --</option>
            <?php foreach ($licencies as $l): ?>
                <?php
                    // Ne pas lister les licenciés déjà dans personnel
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM personnel WHERE fk_id_licencie = ?");
                    $stmt->execute([$l['id_licencie']]);
                    if ($stmt->fetchColumn() > 0) continue;
                ?>
                <option value="<?php echo $l['id_licencie']; ?>"><?php echo htmlspecialchars($l['nom'] . ' ' . $l['prenom']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div style="margin-bottom:10px;">
        <label for="fk_id_type">Type (optionnel) :</label><br>
        <select name="fk_id_type" id="fk_id_type" style="width: 300px;">
            <option value="">-- Aucun --</option>
            <?php foreach ($types as $t): ?>
                <option value="<?php echo $t['id_type']; ?>"><?php echo htmlspecialchars($t['libelle']); ?></option>
            <?php endforeach; ?>
        </select>
        <p style="font-size: 0.9em; color: #666;">Utilise la table `type_personnel` (id_type, libelle).</p>
    </div>

    <div style="margin-bottom:10px;">
        <label for="date_entree">Date d'entrée :</label><br>
        <input type="date" name="date_entree" id="date_entree" style="width: 200px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="remarques">Remarques (optionnel) :</label><br>
        <textarea name="remarques" id="remarques" rows="3" style="width: 400px;"></textarea>
    </div>

    <button type="submit" style="padding: 8px 12px; background-color: #007bff; color: white; border: none;">Ajouter</button>
    <a href="gestion_personnel.php" style="margin-left: 10px;">Annuler</a>
</form>

<?php require_once 'includes/footer.php'; ?>
