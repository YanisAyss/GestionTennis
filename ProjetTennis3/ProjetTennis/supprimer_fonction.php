<?php
require_once 'includes/auth.php';
require_role(['Administrateur']);
require_once 'database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: gestion_fonctions.php?statut=erreur');
    exit();
}

try {
    // Vérifier contraintes FK : si des mandats utilisent cette fonction, refuser la suppression
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM mandat_bureau WHERE fk_id_fonction = ?");
    $stmt->execute([$id]);
    if ($stmt->fetchColumn() > 0) {
        header('Location: gestion_fonctions.php?statut=erreur_fk');
        exit();
    }

    $stmt2 = $pdo->prepare("DELETE FROM fonction_bureau WHERE id_fonction = ?");
    $stmt2->execute([$id]);
    header('Location: gestion_fonctions.php?statut=success');
    exit();
} catch (PDOException $e) {
    header('Location: gestion_fonctions.php?statut=erreur');
    exit();
}
?>