<?php
// FICHIER : ajouter_inscription.php
require_once 'includes/auth.php';
require_once 'database.php';

require_role(['Administrateur']);

$message_success = '';
$erreurs = [];
$id_licencie_selectionne = null; // Pour garder la sélection après une erreur
$id_formule_selectionnee = null;

// ------------------------------------------------------------------
// 1. RÉCUPÉRATION DES LISTES POUR LES SELECTS
// ------------------------------------------------------------------
try {
    // Récupérer tous les licenciés (Nom, Prénom, ID)
    $stmt_licencies = $pdo->prepare("SELECT id_licencie, nom, prenom FROM Licencie ORDER BY nom ASC");
    $stmt_licencies->execute();
    $licencies = $stmt_licencies->fetchAll(PDO::FETCH_ASSOC);

    // Récupérer toutes les formules (Libellé, ID)
    $stmt_formules = $pdo->prepare("SELECT id_formule, libelle_formule FROM Formule ORDER BY libelle_formule ASC");
    $stmt_formules->execute();
    $formules = $stmt_formules->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $erreurs[] = "Erreur BDD lors de la récupération des listes : " . $e->getMessage();
    $licencies = [];
    $formules = [];
}

// ------------------------------------------------------------------
// 2. TRAITEMENT POST : Insertion de l'association
// ------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($erreurs)) {
    
    // a. Assainissement et récupération
    $id_licencie_selectionne = filter_input(INPUT_POST, 'id_licencie', FILTER_VALIDATE_INT);
    $id_formule_selectionnee = filter_input(INPUT_POST, 'id_formule', FILTER_VALIDATE_INT);
    
    // b. Validation des IDs
    if (!$id_licencie_selectionne) {
        $erreurs[] = "Veuillez sélectionner un licencié valide.";
    }
    if (!$id_formule_selectionnee) {
        $erreurs[] = "Veuillez sélectionner une formule valide.";
    }

    // c. Vérification de l'unicité (pour éviter une double inscription)
    if (empty($erreurs)) {
        try {
            $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM Inscription WHERE fk_id_licencie = ? AND fk_id_formule = ?");
            $stmt_check->execute([$id_licencie_selectionne, $id_formule_selectionnee]);
            
            if ($stmt_check->fetchColumn() > 0) {
                // Redirection spécifique car c'est une erreur métier courante
                header("Location: gestion_inscriptions.php?statut=erreur_exist");
                exit();
            }
        } catch (PDOException $e) {
            $erreurs[] = "Erreur BDD lors de la vérification d'existence.";
        }
    }

    // d. Exécution de l'INSERT si tout est OK
    if (empty($erreurs)) {
        try {
            // Note : Pas besoin d'un ID auto-incrémenté ici, la clé primaire est la combinaison des deux FK
            $sql = "INSERT INTO Inscription (fk_id_licencie, fk_id_formule) VALUES (?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_licencie_selectionne, $id_formule_selectionnee]);

            // Succès : Redirection vers la liste des inscriptions
            header("Location: gestion_inscriptions.php?statut=success");
            exit();

        } catch (PDOException $e) {
            $erreurs[] = "Erreur SQL lors de l'inscription : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscrire Licencié - TennisClub Admin</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <header>
        <h1>Inscrire un Licencié à une Formule</h1>
        <p><a href="gestion_inscriptions.php">Liste des Inscriptions</a> | <a href="logout.php">Déconnexion</a></p>
    </header>

    <main>
        
        <?php if (!empty($erreurs)): ?>
            <div style="border: 1px solid red; padding: 10px; margin-bottom: 20px; background-color: #ffe0e0;">
                <p style="color: red; font-weight: bold;">Erreurs :</p>
                <ul>
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?php echo $erreur; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="ajouter_inscription.php">
            
            <label for="id_licencie">Sélectionner un Licencié *:</label>
            <select id="id_licencie" name="id_licencie" required style="width: 300px;">
                <option value="">-- Choisir un licencié --</option>
                <?php foreach ($licencies as $licencie): ?>
                    <?php 
                        $selected = ($id_licencie_selectionne == $licencie['id_licencie']) ? 'selected' : '';
                        $nom_complet = htmlspecialchars($licencie['nom'] . ' ' . $licencie['prenom']);
                    ?>
                    <option value="<?php echo $licencie['id_licencie']; ?>" <?php echo $selected; ?>>
                        <?php echo $nom_complet; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <br><br>

            <label for="id_formule">Sélectionner une Formule *:</label>
            <select id="id_formule" name="id_formule" required style="width: 300px;">
                <option value="">-- Choisir une formule --</option>
                <?php foreach ($formules as $formule): ?>
                    <?php 
                        $selected = ($id_formule_selectionnee == $formule['id_formule']) ? 'selected' : '';
                        $libelle = htmlspecialchars($formule['libelle_formule']);
                    ?>
                    <option value="<?php echo $formule['id_formule']; ?>" <?php echo $selected; ?>>
                        <?php echo $libelle; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <br><br>
            
            <button type="submit">Inscrire le Licencié à cette Formule</button>
        </form>
    </main>
</body>
</html>