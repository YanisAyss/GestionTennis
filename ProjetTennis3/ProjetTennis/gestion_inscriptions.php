<?php

require_once 'includes/auth.php';
require_once 'database.php';

require_login();
$isAdmin = is_admin();

$erreur_bdd = null;


try {
   
    $sql = "
        SELECT 
            L.id_licencie,
            L.nom, 
            L.prenom, 
            F.id_formule,
            F.libelle_formule
        FROM Licencie L
        JOIN Inscription I ON L.id_licencie = I.fk_id_licencie
        JOIN Formule F ON I.fk_id_formule = F.id_formule
        ORDER BY L.nom ASC, F.libelle_formule ASC
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $erreur_bdd = "Erreur lors de la récupération des inscriptions : " . $e->getMessage();
    $inscriptions = []; 
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Inscriptions - TennisClub Admin</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Gestion des Inscriptions Licencié ↔ Formule</h1>
        <p><a href="dashboard.php">Retour au Tableau de Bord</a> | <a href="logout.php">Déconnexion</a></p>
    </header>

    <main>
        
        <?php 
        // Affichage des messages de statut (Succès/Erreur d'ajout, suppression)
        if (isset($_GET['statut'])) {
            $statut = $_GET['statut'];
            $message = '';
            $style = 'color: green; font-weight: bold;';

            if ($statut == 'success') {
                $message = "✅ Inscription/désinscription effectuée avec succès.";
            } elseif ($statut == 'erreur_exist') {
                $message = "⚠️ Erreur : Le licencié est déjà inscrit à cette formule (association déjà existante).";
                $style = 'color: orange;';
            } elseif (in_array($statut, ['erreur_bdd', 'erreur_id'])) {
                $message = "❌ Une erreur est survenue lors de l'opération.";
                $style = 'color: red;';
            }
            if ($message) {
                echo "<p style=\"$style\">$message</p>";
            }
        }
        ?>

        <?php if ($erreur_bdd): ?>
            <p style="color: red;">⚠️ <?php echo $erreur_bdd; ?></p>
        <?php endif; ?>

        <h2>Liste des Associations Actuelles</h2>
        
        <?php if ($isAdmin): ?>
        <p><a href="ajouter_inscription.php" style="padding: 10px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px;">+ Inscrire un Licencié à une Formule</a></p>
        <?php endif; ?>

        <?php if (count($inscriptions) > 0): ?>
            <table border="1" style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <thead>
                    <tr style="background-color: #f2f2f2;">
                        <th>Licencié (ID: Nom Prénom)</th>
                        <th>Formule</th>
                        <?php if ($isAdmin): ?><th>Action</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inscriptions as $inscription): ?>
                    <tr>
                        <td>
                            (ID: <?php echo htmlspecialchars($inscription['id_licencie']); ?>) 
                            <?php echo htmlspecialchars($inscription['nom'] . ' ' . $inscription['prenom']); ?>
                        </td>
                        <td><?php echo htmlspecialchars($inscription['libelle_formule']); ?></td>
                        <?php if ($isAdmin): ?>
                        <td>
                            <a href="supprimer_inscription.php?licencie_id=<?php echo $inscription['id_licencie']; ?>&formule_id=<?php echo $inscription['id_formule']; ?>" onclick="return confirm('Confirmer la désinscription de <?php echo $inscription['nom']; ?> de la formule <?php echo $inscription['libelle_formule']; ?> ?');">Désinscrire</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Aucune inscription n'est enregistrée pour le moment. Vous devez d'abord lier un licencié à une formule.</p>
        <?php endif; ?>
    </main>
</body>
</html>