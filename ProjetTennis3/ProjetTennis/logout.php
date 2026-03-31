<?php
session_start();

// Supprimer toutes les variables de session 
$_SESSION = array(); 

// Si l'utilisateur utilise encore des cookies de session, on les détruit aussi
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
// Détruire la session côté serveur
session_destroy();

// Rediriger l'utilisateur vers la page de connexion
header("Location: login.php");
exit(); 
?>