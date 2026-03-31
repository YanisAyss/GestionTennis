<?php
// FICHIER : exporter_licencies.php - Génère un fichier CSV

require_once 'includes/auth.php';
require_role(['Administrateur']);
require_once 'database.php';

// ----------------------------------------------------
// 2. PRÉPARATION DU FLUX DE SORTIE
// ----------------------------------------------------
$filename = 'export_licencies_' . date('Ymd_His') . '.csv';
$output = null; 

// ----------------------------------------------------
// 3. RÉCUPÉRATION DES DONNÉES (AJUSTEMENT DES COLONNES)
// ----------------------------------------------------
try {
    // REQUÊTE AJUSTÉE : J'utilise uniquement les colonnes visibles dans ta table Licencie
    $sql = "SELECT id_licencie, numero_licence, nom, prenom, email, telephone, adresse, date_naissance, date_adhesion FROM Licencie ORDER BY nom ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $licencies = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Affiche l'erreur SQL si elle existe (pour le débogage)
    die("❌ Erreur de base de données lors de l'export. Détail: " . $e->getMessage());
}

// ----------------------------------------------------
// 4. ÉCRITURE DU FICHIER CSV
// ----------------------------------------------------

if (!empty($licencies)) {
    
    // Si la requête a réussi et qu'il y a des données, on envoie les headers
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $output = fopen('php://output', 'w'); // Ouvre le flux

    // a. Écrire la ligne d'en-têtes (Noms des colonnes pour le CSV)
    $colonnes = [
        'ID_LICENCIE', 
        'N_LICENCE', 
        'NOM', 
        'PRENOM', 
        'EMAIL', 
        'TELEPHONE', 
        'ADRESSE_COMPLETE', // Libellé ajusté pour le fichier
        'DATE_NAISSANCE',
        'DATE_ADHESION'
    ];
    // Séparateur : point-virgule (standard pour l'Europe/Excel)
    fputcsv($output, $colonnes, ';'); 
    
    // b. Écrire les lignes de données
    foreach ($licencies as $licencie) {
        // fputcsv écrit la ligne (séparateur ;)
        fputcsv($output, $licencie, ';'); 
    }
    
    // Fermer le flux
    fclose($output);
} else {
    // Si aucune donnée n'a été récupérée
    die("Aucun licencié à exporter.");
}

exit();

?>