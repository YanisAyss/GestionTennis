<?php
// FICHIER : ajouter_formule.php
require_once 'includes/auth.php';
require_once 'database.php';

require_role(['Administrateur']);

$libelle_formule = '';
$message_success = '';
$erreurs = [];

// Traitement du formulaire quand il est soumis (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Assainissement et récupération
    $libelle_formule = htmlspecialchars(trim($_POST['libelle_formule'] ?? ''));
    
    // 2. Validation Côté Serveur
    if (empty($libelle_formule)) {
        $erreurs[] = "Le libellé de la formule est obligatoire.";
    }

    // 3. Vérification de l'unicité
    if (empty($erreurs)) {
        try {
            $stmt = $pdo->prepare("SELECT id_formule FROM Formule WHERE libelle_formule = ?");
            $stmt->execute([$libelle_formule]);
            if ($stmt->fetch()) {
                $erreurs[] = "Cette formule existe déjà. Choisissez un autre libellé.";
            }
        } catch (PDOException $e) {
            $erreurs[] = "Erreur de base de données lors de la vérification.";
        }
    }

    // 4. Insertion en base de données si aucune erreur
    if (empty($erreurs)) {
        try {
            $sql = "INSERT INTO Formule (libelle_formule) VALUES (?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$libelle_formule]);

            $message_success = "✅ La formule **" . $libelle_formule . "** a été ajoutée avec succès !";
            // Redirection vers la liste après succès (méthode PRG)
            header("Location: gestion_formules.php?statut=success");
            exit();

        } catch (PDOException $e) {
            $erreurs[] = "Erreur SQL lors de l'ajout : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une Formule - TennisClub Admin</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <header>
        <h1>Ajouter une nouvelle Formule</h1>
        <p><a href="gestion_formules.php">Liste des Formules</a> | <a href="logout.php">Déconnexion</a></p>
    </header>

    <main>
        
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

        <form method="POST" action="ajouter_formule.php">
            
            <label for="libelle_formule">Libellé de la Formule *:</label>
            <input type="text" id="libelle_formule" name="libelle_formule" value="<?php echo htmlspecialchars($libelle_formule); ?>" required style="width: 300px;"><br><br>
            
            <button type="submit">Enregistrer la Formule</button>
        </form>
    </main>
</body>
</html>