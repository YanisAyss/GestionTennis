<?php
require_once 'includes/auth.php';
require_role(['Administrateur']);
require_once 'database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: gestion_personnel.php?statut=erreur');
    exit();
}

try {
    $stmt = $pdo->prepare("SELECT actif FROM personnel WHERE id_personnel = ?");
    $stmt->execute([$id]);
    $current = $stmt->fetchColumn();
    if ($current === false) {
        header('Location: gestion_personnel.php?statut=erreur');
        exit();
    }

    $new = $current ? 0 : 1;
    $stmt2 = $pdo->prepare("UPDATE personnel SET actif = ? WHERE id_personnel = ?");
    $stmt2->execute([$new, $id]);

    header('Location: gestion_personnel.php?statut=toggle_ok');
    exit();
} catch (PDOException $e) {
    header('Location: gestion_personnel.php?statut=erreur');
    exit();
}
?>