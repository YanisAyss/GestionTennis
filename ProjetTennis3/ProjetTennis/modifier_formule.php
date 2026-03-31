<?php
// FICHIER : modifier_formule.php
require_once 'includes/auth.php';
require_once 'database.php';

require_role(['Administrateur']);

// Initialisation des variables
$id_formule = null;
$libelle_formule = '';
$message_success = '';
$erreurs = [];


// ------------------------------------------------------------------
// 1. GESTION DE L'ID (GET ou POST)
// ------------------------------------------------------------------

// Récupérer l'ID soit depuis l'URL (GET), soit depuis le formulaire caché (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_formule = $_POST['id_formule'] ?? null;
} elseif (isset($_GET['id'])) {
    $id_formule = $_GET['id'];
}

// Vérifier si l'ID est valide
if (!filter_var($id_formule, FILTER_VALIDATE_INT)) {
    header("Location: gestion_formules.php?statut=erreur_id");
    exit();
}


// ------------------------------------------------------------------
// 2. TRAITEMENT POST : Mise à jour des données (UPDATE)
// ------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // a. Assainissement
    $nouveau_libelle = htmlspecialchars(trim($_POST['libelle_formule'] ?? ''));
    $libelle_formule = $nouveau_libelle; // Utilisé pour pré-remplir le formulaire
    
    // b. Validation Côté Serveur
    if (empty($nouveau_libelle)) {
        $erreurs[] = "Le libellé de la formule est obligatoire.";
    }

    // c. Vérification de l'unicité (Sauf pour la formule qu'on est en train de modifier !)
    if (empty($erreurs)) {
        try {
            $stmt = $pdo->prepare("SELECT id_formule FROM Formule WHERE libelle_formule = ? AND id_formule != ?");
            $stmt->execute([$nouveau_libelle, $id_formule]);
            if ($stmt->fetch()) {
                $erreurs[] = "Ce libellé existe déjà pour une autre formule.";
            }
        } catch (PDOException $e) {
            $erreurs[] = "Erreur BDD lors de la vérification d'unicité.";
        }
    }

    // d. Exécution de l'UPDATE si tout est OK
    if (empty($erreurs)) {
        try {
            $sql = "UPDATE Formule SET libelle_formule = ? WHERE id_formule = ?";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nouveau_libelle, $id_formule]);

            $message_success = "✅ La formule a été renommée en **" . $nouveau_libelle . "** avec succès !";
            // Pas de redirection pour que l'utilisateur voit la mise à jour immédiate
            
        } catch (PDOException $e) {
            $erreurs[] = "Erreur SQL lors de la mise à jour : " . $e->getMessage();
        }
    }
}


// ------------------------------------------------------------------
// 3. RÉCUPÉRATION INITIALE DES DONNÉES (Pour pré-remplir le formulaire)
// ------------------------------------------------------------------

// On ne récupère les données de la base que si on n'a pas soumis le formulaire, 
// ou si la soumission a eu une erreur (pour conserver les valeurs saisies par l'utilisateur).
if ($_SERVER["REQUEST_METHOD"] != "POST" || !empty($erreurs)) {
    try {
        $stmt = $pdo->prepare("SELECT libelle_formule FROM Formule WHERE id_formule = ?");
        $stmt->execute([$id_formule]);
        $formule_actuelle = $stmt->fetch(PDO::FETCH_ASSOC);

        // Si la formule n'existe pas
        if (!$formule_actuelle) {
            header("Location: gestion_formules.php?statut=non_trouve");
            exit();
        }
        
        // Pré-remplissage
        $libelle_formule = $formule_actuelle['libelle_formule'];
        
    } catch (PDOException $e) {
        $erreurs[] = "Erreur critique de base de données lors de la récupération : " . $e->getMessage();
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Formule - TennisClub Admin</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <header>
        <h1>Modifier Formule : <?php echo htmlspecialchars($libelle_formule); ?></h1>
        <p><a href="gestion_formules.php">Liste des Formules</a> | <a href="logout.php">Déconnexion</a></p>
    </header>

    <main>
        
        <?php if ($message_success): ?>
            <p style="color: green; font-weight: bold;"><?php echo $message_success; ?></p>
        <?php endif; ?>

        <?php if (!empty($erreurs)): ?>
            <div style="border: 1px solid red; padding: 10px; margin-bottom: 20px; background-color: #ffe0e0;">
                <p style="color: red; font-weight: bold;">Erreurs de validation :</p>
                <ul>
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?php echo $erreur; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="modifier_formule.php?id=<?php echo $id_formule; ?>">
            <input type="hidden" name="id_formule" value="<?php echo htmlspecialchars($id_formule); ?>">
            
            <label for="libelle_formule">Nouveau Libellé *:</label>
            <input type="text" id="libelle_formule" name="libelle_formule" value="<?php echo htmlspecialchars($libelle_formule); ?>" required style="width: 300px;"><br><br>
            
            <button type="submit">Enregistrer les modifications</button>
        </form>
    </main>
</body>
</html>