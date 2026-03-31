<?php
// FICHIER : supprimer_inscription.php
require_once 'includes/auth.php';
require_once 'database.php';

require_role(['Administrateur']);

$licencie_id = filter_input(INPUT_GET, 'licencie_id', FILTER_VALIDATE_INT);
$formule_id = filter_input(INPUT_GET, 'formule_id', FILTER_VALIDATE_INT);

// Si l'un des IDs est manquant ou invalide
if (!$licencie_id || !$formule_id) {
    header("Location: gestion_inscriptions.php?statut=erreur_id");
    exit();
}

try {
    // Suppression de l'entrée dans la table de jointure Inscription
    $sql = "DELETE FROM Inscription WHERE fk_id_licencie = ? AND fk_id_formule = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$licencie_id, $formule_id]);

    $rows_deleted = $stmt->rowCount();

    if ($rows_deleted > 0) {
        // Suppression réussie
        $statut = "success";
    } else {
        // L'association n'existait pas
        $statut = "non_trouve"; 
    }

} catch (PDOException $e) {
    $statut = "erreur_bdd";
}


header("Location: gestion_inscriptions.php?statut=" . $statut);
exit();
?>