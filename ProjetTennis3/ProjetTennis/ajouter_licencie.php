<?php
// FICHIER : ajouter_licencie.php
require_once 'includes/auth.php';
require_once 'database.php';

require_role(['Administrateur']);

$numero_licence = '';
$nom = '';
$prenom = '';
$email = '';
$telephone = ''; 
$adresse = '';
$date_naissance = '';

$message_success = '';
$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
   
    $numero_licence = htmlspecialchars(trim($_POST['numero_licence'] ?? ''));
    $nom = htmlspecialchars(trim($_POST['nom'] ?? ''));
    $prenom = htmlspecialchars(trim($_POST['prenom'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $telephone = htmlspecialchars(trim($_POST['telephone'] ?? ''));
    $adresse = htmlspecialchars(trim($_POST['adresse'] ?? ''));
    $date_naissance = $_POST['date_naissance'] ?? '';
    $date_adhesion = $_POST['date_adhesion'] ?? '';
    
  
    if (empty($erreurs)) {
        try {
            $sql = "INSERT INTO Licencie (numero_licence, nom, prenom, email, telephone, adresse, date_naissance, date_adhesion) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            
            // Exécution de l'insertion
            $stmt->execute([
                $numero_licence, 
                $nom, 
                $prenom, 
                $email, 
                $telephone, 
                $adresse, 
                $date_naissance,
                $date_adhesion
            ]);

            $message_success = "Le licencié **" . $nom . " " . $prenom . "** a été ajouté avec succès !";
            // Réinitialiser les variables après succès
            $numero_licence = $nom = $prenom = $email = $telephone = $adresse = $date_naissance = $date_adhesion = '';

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
    <title>Ajouter un Licencié - TennisClub Admin</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <header>
        <h1>Ajouter un nouveau Licencié</h1>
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

        <form method="POST" action="ajouter_licencie.php">
            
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

            <button type="submit">Enregistrer le Licencié</button>
        </form>
    </main>
</body>
</html>