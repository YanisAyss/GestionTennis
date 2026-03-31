<?php
// FICHIER : supprimer_licencie.php
require_once 'includes/auth.php';
require_once 'database.php';

require_role(['Administrateur']);

// On s'assure que l'ID est bien présent dans l'URL et est un nombre entier
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    // Si l'ID est manquant ou invalide, on redirige
    header("Location: gestion_licencies.php?statut=erreur_id");
    exit();
}

$id_a_supprimer = $_GET['id'];

try {
    // Requête préparée pour la suppression (Sécurité SQL Injection)
    $stmt = $pdo->prepare("DELETE FROM Licencie WHERE id_licencie = ?");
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
    // En cas d'erreur de BDD (ex: problème de clé étrangère, bien que peu probable ici car Inscription gère le CASCADE)
    $statut = "erreur_bdd";
}

// On redirige toujours après une action (méthode PRG - Post/Redirect/Get)
header("Location: gestion_licencies.php?statut=" . $statut);
exit();
?>