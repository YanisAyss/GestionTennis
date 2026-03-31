<?php
// FICHIER : supprimer_formule.php
require_once 'includes/auth.php';
require_once 'database.php';

require_role(['Administrateur']);

// ----------------------------------------------------
// 2. VÉRIFICATION ET RÉCUPÉRATION DE L'ID
// ----------------------------------------------------
// On s'assure que l'ID est bien présent dans l'URL et est un nombre entier
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    // Si l'ID est manquant ou invalide, on redirige
    header("Location: gestion_formules.php?statut=erreur_id");
    exit();
}

$id_a_supprimer = $_GET['id'];

// ----------------------------------------------------
// 3. EXÉCUTION DE LA SUPPRESSION (DELETE)
// ----------------------------------------------------
try {
    // Requête préparée pour la suppression (Sécurité SQL Injection)
    $stmt = $pdo->prepare("DELETE FROM Formule WHERE id_formule = ?");
    $stmt->execute([$id_a_supprimer]);

    // Récupérer le nombre de lignes affectées (pour le message de succès)
    $rows_deleted = $stmt->rowCount();

    if ($rows_deleted > 0) {
        // Suppression réussie
        $statut = "success";
    } else {
        // L'ID n'existe pas
        $statut = "non_trouve";
    }

} catch (PDOException $e) {
    // Cas le plus fréquent : Clé étrangère dans la table Inscription
    if ($e->getCode() == 23000) { // Code d'erreur SQL pour Foreign Key Constraint
         $statut = "erreur_fk";
    } else {
        $statut = "erreur_bdd";
    }
}

// ----------------------------------------------------
// 4. REDIRECTION VERS LA LISTE AVEC UN MESSAGE
// ----------------------------------------------------
header("Location: gestion_formules.php?statut=" . $statut);
exit();
?>