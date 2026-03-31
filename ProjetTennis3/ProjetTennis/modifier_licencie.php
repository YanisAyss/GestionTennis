<?php
// FICHIER : modifier_licencie.php
require_once 'includes/auth.php';
require_once 'database.php';

require_role(['Administrateur']);

// Initialisation des variables pour éviter les erreurs Undefined variable
$id_licencie = null;
$numero_licence = '';
$nom = '';
$prenom = '';
$email = '';
$telephone = ''; 
$adresse = '';
$date_naissance = '';

$message_success = '';
$erreurs = [];


// ------------------------------------------------------------------
// 1. GESTION DE L'ID (GET ou POST)
// ------------------------------------------------------------------

// Récupérer l'ID soit depuis l'URL (GET), soit depuis le formulaire caché (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_licencie = $_POST['id_licencie'] ?? null;
} elseif (isset($_GET['id'])) {
    $id_licencie = $_GET['id'];
}

// Vérifier si l'ID est valide
if (!filter_var($id_licencie, FILTER_VALIDATE_INT)) {
    header("Location: gestion_licencies.php?statut=erreur_id");
    exit();
}


// ------------------------------------------------------------------
// 2. TRAITEMENT POST : Mise à jour des données (UPDATE)
// ------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // a. Assainissement des données soumises
    $numero_licence = htmlspecialchars(trim($_POST['numero_licence'] ?? ''));
    $nom = htmlspecialchars(trim($_POST['nom'] ?? ''));
    $prenom = htmlspecialchars(trim($_POST['prenom'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $telephone = htmlspecialchars(trim($_POST['telephone'] ?? ''));
    $adresse = htmlspecialchars(trim($_POST['adresse'] ?? ''));
    $date_naissance = $_POST['date_naissance'] ?? '';
    $date_adhesion = $_POST['date_adhesion'] ?? '';
    
    // b. Validation côté Serveur (similaire à ajouter_licencie.php)
    
    if (empty($numero_licence)) $erreurs[] = "Le numéro de licence est obligatoire.";
    if (empty($nom)) $erreurs[] = "Le nom est obligatoire.";
    if (empty($prenom)) $erreurs[] = "Le prénom est obligatoire.";
    if (empty($email)) $erreurs[] = "L'email est obligatoire.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = "Le format de l'email est invalide.";

    // c. Vérification de l'unicité (Sauf pour l'enregistrement actuel !)
    if (empty($erreurs)) {
        try {
            // Vérification du numéro de licence
            $stmt_licence = $pdo->prepare("SELECT id_licencie FROM Licencie WHERE numero_licence = ? AND id_licencie != ?");
            $stmt_licence->execute([$numero_licence, $id_licencie]);
            if ($stmt_licence->fetch()) {
                $erreurs[] = "Ce numéro de licence est déjà utilisé par un autre licencié.";
            }

            // Vérification de l'email
            $stmt_email = $pdo->prepare("SELECT id_licencie FROM Licencie WHERE email = ? AND id_licencie != ?");
            $stmt_email->execute([$email, $id_licencie]);
            if ($stmt_email->fetch()) {
                $erreurs[] = "Cet email est déjà utilisé par un autre licencié.";
            }
        } catch (PDOException $e) {
            $erreurs[] = "Erreur BDD lors de la vérification d'unicité.";
        }
    }

    // d. Exécution de l'UPDATE si tout est OK
    if (empty($erreurs)) {
        try {
            $sql = "UPDATE Licencie SET 
                        numero_licence = ?, 
                        nom = ?, 
                        prenom = ?, 
                        email = ?, 
                        telephone = ?, 
                        adresse = ?, 
                        date_naissance = ?,
                        date_adhesion = ?
                    WHERE id_licencie = ?";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $numero_licence, 
                $nom, 
                $prenom, 
                $email, 
                $telephone, 
                $adresse, 
                $date_naissance,
                $date_adhesion,
                $id_licencie
            ]);

            $message_success = "✅ Le licencié a été mis à jour avec succès !";
            // On ne redirige pas pour que l'utilisateur puisse voir immédiatement les modifications dans le formulaire
            
        } catch (PDOException $e) {
            $erreurs[] = "Erreur SQL lors de la mise à jour : " . $e->getMessage();
        }
    }
}


try {
    $stmt = $pdo->prepare("SELECT * FROM Licencie WHERE id_licencie = ?");
    $stmt->execute([$id_licencie]);
    $licencie_actuel = $stmt->fetch(PDO::FETCH_ASSOC);

    // Si le licencié n'existe pas, on redirige
    if (!$licencie_actuel) {
        header("Location: gestion_licencies.php?statut=non_trouve");
        exit();
    }

    // Pré-remplissage des variables, MAIS seulement si ce n'est pas un POST (car POST utilise les données saisies)
    if ($_SERVER["REQUEST_METHOD"] != "POST" || !empty($erreurs)) {
        $numero_licence = $licencie_actuel['numero_licence'];
        $nom = $licencie_actuel['nom'];
        $prenom = $licencie_actuel['prenom'];
        $email = $licencie_actuel['email'];
        $telephone = $licencie_actuel['telephone'];
        $adresse = $licencie_actuel['adresse'];
        $date_naissance = $licencie_actuel['date_naissance'];
        $date_adhesion = $licencie_actuel['date_adhesion'];
    }
    
} catch (PDOException $e) {
    // Erreur critique lors de la récupération initiale
    $erreurs[] = "Erreur critique de base de données : " . $e->getMessage();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Licencié - TennisClub Admin</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <header>
        <h1>Modifier Licencié : <?php echo htmlspecialchars($nom . ' ' . $prenom); ?></h1>
        <p><a href="gestion_licencies.php">Liste des Licenciés</a> | <a href="logout.php">Déconnexion</a></p>
    </header>

    <main>
        
        <?php if ($message_success): ?>
            <div class="message-success">
                <?php echo $message_success; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($erreurs)): ?>
            <div class="message-error">
                <p><strong>Erreurs de validation :</strong></p>
                <ul>
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?php echo $erreur; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="modifier_licencie.php?id=<?php echo $id_licencie; ?>">
            <input type="hidden" name="id_licencie" value="<?php echo htmlspecialchars($id_licencie); ?>">
            
            <label for="numero_licence">N° Licence *:</label>
            <input type="text" id="numero_licence" name="numero_licence" value="<?php echo htmlspecialchars($numero_licence); ?>" required><br><br>

            <label for="nom">Nom *:</label>
            <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($nom); ?>" required><br><br>

            <label for="prenom">Prénom *:</label>
            <input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars($prenom); ?>" required><br><br>
            
            <label for="email">Email *:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required><br><br>
            
            <label for="telephone">Téléphone :</label>
            <input type="text" id="telephone" name="telephone" value="<?php echo htmlspecialchars($telephone); ?>"><br><br>

            <label for="adresse">Adresse :</label>
            <input type="text" id="adresse" name="adresse" value="<?php echo htmlspecialchars($adresse); ?>"><br><br>
            
            <label for="date_naissance">Date de Naissance :</label>
            <input type="date" id="date_naissance" name="date_naissance" value="<?php echo htmlspecialchars($date_naissance); ?>"><br><br>
            
            <label for="date_adhesion">Date d'Adhésion :</label>
            <input type="date" id="date_adhesion" name="date_adhesion" value="<?php echo htmlspecialchars($date_adhesion); ?>"><br><br>
            
            <button type="submit">Enregistrer les modifications</button>
        </form>
    </main>
</body>
</html>