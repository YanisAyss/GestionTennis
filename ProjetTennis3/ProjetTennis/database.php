<?php

require_once('config_secret.php'); 

$host = DB_HOST;
$db   = DB_NAME;
$user = DB_USER;
$pass = DB_PASS;
$charset = 'utf8mb4';

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    
    // Options de connexion PDO
    $options = [
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES $charset", // Assurer UTF-8
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,      
    ];

    // Création de l'objet PDO
    $pdo = new PDO($dsn, $user, $pass, $options);

} catch (\PDOException $e) {
    
    die("❌ Erreur critique de connexion à la base de données : " . $e->getMessage());
}

?>