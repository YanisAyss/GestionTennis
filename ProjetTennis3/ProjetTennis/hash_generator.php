<?php
// FICHIER TEMPORAIRE : hash_generator.php
$password_clair = 'Bts2025Tennis*'; // CHOISIS UN NOUVEAU MOT DE PASSE SIMPLE
$hash = password_hash($password_clair, PASSWORD_BCRYPT);

echo "Mot de passe clair : " . $password_clair . "<br>";
echo "Hash généré : <strong>" . $hash . "</strong>";

// Copie le hash affiché à l'écran !
?>