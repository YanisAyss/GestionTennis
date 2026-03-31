<?php
// includes/personnel_helpers.php
require_once __DIR__ . '/../database.php';

function get_licencies_for_select(PDO $pdo) {
    $stmt = $pdo->prepare("SELECT id_licencie, nom, prenom FROM Licencie ORDER BY nom ASC, prenom ASC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_fonctions_for_select(PDO $pdo) {
    $stmt = $pdo->prepare("SELECT id_fonction, libelle FROM fonction_bureau ORDER BY libelle ASC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_type_personnel_for_select(PDO $pdo) {
    $stmt = $pdo->prepare("SELECT id_type, libelle FROM type_personnel ORDER BY libelle ASC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Vérifie s'il existe un conflit de mandat pour la fonction "Président".
 * Renvoie true s'il y a un conflit (donc refuse l'ajout/modification), false sinon.
 *
 * Règle : pas de mandat `Président` avec chevauchement de dates (date_fin NULL = en cours).
 */
function check_president_conflict(PDO $pdo, $fk_id_fonction, $date_debut, $date_fin = null, $exclude_mandat_id = null) {
    // On récupère le libellé de la fonction fournie
    $stmt = $pdo->prepare("SELECT libelle FROM fonction_bureau WHERE id_fonction = ?");
    $stmt->execute([$fk_id_fonction]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) return false; // fonction inconnue -> pas de conflit ici

    if (strtolower(trim($row['libelle'])) !== 'président' && strtolower(trim($row['libelle'])) !== 'president') {
        return false; // Si ce n'est pas la fonction Président, pas de vérification spéciale
    }

    // On compare les plages : [date_debut, date_fin_or_inf]
    $new_start = $date_debut;
    $new_end = $date_fin ?: '9999-12-31';

    $sql = "SELECT COUNT(*) FROM mandat_bureau m
            WHERE m.fk_id_fonction = ?
              AND (COALESCE(m.date_fin, '9999-12-31') >= ?)
              AND (? >= m.date_debut)";

    $params = [$fk_id_fonction, $new_start, $new_start];

    if ($exclude_mandat_id) {
        $sql .= " AND m.id_mandat != ?";
        $params[] = $exclude_mandat_id;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $count = $stmt->fetchColumn();

    return ($count > 0);
}

function get_current_bureau(PDO $pdo) {
    $sql = "SELECT m.id_mandat, m.fk_id_licencie, m.fk_id_fonction, m.date_debut, m.date_fin,
                   f.libelle AS libelle_fonction, l.nom, l.prenom
            FROM mandat_bureau m
            JOIN fonction_bureau f ON m.fk_id_fonction = f.id_fonction
            JOIN Licencie l ON m.fk_id_licencie = l.id_licencie
            WHERE m.date_fin IS NULL
            ORDER BY f.libelle ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_mandats_history(PDO $pdo, $limit = 100) {
    $sql = "SELECT m.id_mandat, m.fk_id_licencie, m.fk_id_fonction, m.date_debut, m.date_fin,
                   f.libelle AS libelle_fonction, l.nom, l.prenom
            FROM mandat_bureau m
            JOIN fonction_bureau f ON m.fk_id_fonction = f.id_fonction
            JOIN Licencie l ON m.fk_id_licencie = l.id_licencie
            WHERE m.date_fin IS NOT NULL
            ORDER BY m.date_fin DESC
            LIMIT ?";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
