<?php
// FICHIER : gestion_formules.php

require_once 'includes/auth.php';
require_once 'database.php'; // Connexion PDO MySQL

require_login();
$isAdmin = is_admin();

// ----------------------------------------------------
// 2. RÉCUPÉRATION DES DONNÉES (READ)
// ----------------------------------------------------
try {
    // Récupération de toutes les formules
    $stmt = $pdo->prepare("SELECT id_formule, libelle_formule FROM Formule ORDER BY libelle_formule ASC");
    $stmt->execute();
    $formules = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Gestion des erreurs de base de données
    $erreur_bdd = "Erreur lors de la récupération des formules : " . $e->getMessage();
    $formules = []; 
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Formules - TennisClub Admin</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <header>
        <h1>Gestion des Formules</h1>
        <p><a href="dashboard.php">Retour au Tableau de Bord</a> | <a href="logout.php">Déconnexion</a></p>
    </header>

    <main>
        
        <?php 
        // Affichage des messages de statut (Succès/Erreur d'ajout, modification, suppression)
        if (isset($_GET['statut'])) {
            $statut = $_GET['statut'];
            $message = '';
            $style = 'color: green; font-weight: bold;';

            if ($statut == 'success') {
                $message = "✅ Opération réussie.";
            } elseif (in_array($statut, ['non_trouve', 'erreur_id'])) {
                $message = "⚠️ Erreur : L'élément est introuvable ou l'ID est invalide.";
                $style = 'color: orange;';
            } elseif ($statut == 'erreur_bdd') {
                $message = "❌ Une erreur de base de données est survenue.";
                $style = 'color: red;';
            }
            if ($message) {
                echo "<p style=\"$style\">$message</p>";
            }
        }
        ?>

        <?php if (isset($erreur_bdd)): ?>
            <p style="color: red;">⚠️ <?php echo $erreur_bdd; ?></p>
        <?php endif; ?>

        <h2>Liste des Formules d'Adhésion</h2>
        
        <?php if ($isAdmin): ?>
        <p><a href="ajouter_formule.php" style="padding: 10px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px;">+ Ajouter une Formule</a></p>
        <?php endif; ?>

        <?php if (count($formules) > 0): ?>
            <table border="1" style="width: 50%; border-collapse: collapse; margin-top: 15px;">
                <thead>
                    <tr style="background-color: #f2f2f2;">
                        <th>ID</th>
                        <th>Libellé de la Formule</th>
                        <?php if ($isAdmin): ?><th>Actions</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($formules as $formule): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($formule['id_formule']); ?></td>
                        <td><?php echo htmlspecialchars($formule['libelle_formule']); ?></td>
                        <?php if ($isAdmin): ?>
                        <td>
                            <a href="modifier_formule.php?id=<?php echo $formule['id_formule']; ?>">Modifier</a> |
                            <a href="supprimer_formule.php?id=<?php echo $formule['id_formule']; ?>" onclick="return confirm('Attention : Supprimer une formule pourrait affecter les inscriptions. Confirmer ?');">Supprimer</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Aucune formule trouvée dans la base de données. Ajoutez-en une pour commencer !</p>
        <?php endif; ?>
    </main>
</body>
</html>