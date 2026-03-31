<?php
// FICHIER : politique_confidentialite.php
session_start(); 
// Assurez-vous que ce fichier est dans le même répertoire que vos autres scripts

// La vérification admin est optionnelle si cette page doit être publique
// if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== TRUE) {
//     header("Location: login.php");
//     exit();
// }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Politique de Confidentialité - TennisClub</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <header>
        <h1>Politique de Confidentialité et RGPD</h1>
        <p><a href="dashboard.php">Retour au Tableau de Bord</a> | <a href="logout.php">Déconnexion</a></p>
    </header>

    <main>
        <p>Cette politique de confidentialité explique comment le TennisClub (via cette application de gestion) utilise les données personnelles que nous collectons lorsque vous utilisez nos services d'adhésion et d'inscription.</p>

     
        
        <h2>1. Quelles données nous collectons</h2>
        <p>Nous collectons les données personnelles suivantes des licenciés :</p>
        <ul>
            <li>Identification: Nom, prénom, date de naissance, adresse email, numéro de téléphone.</li>
            <li>Informations relatives à la licence : Numéro de licence.</li>
            <li>Informations d'adhésion : Formules et inscriptions choisies.</li>
        </ul>

    
        
        <h2>2. Comment nous collectons vos données</h2>
        <p>La majorité des données sont collectées lorsque vous ou l'administrateur du club les fournissez directement lors de :</p>
        <ul>
            <li>L'ajout manuel d'un nouveau licencié dans l'interface d'administration.</li>
            <li>La modification d'une fiche licencié existante.</li>
            <li>L'inscription à une formule.</li>
        </ul>

       

        <h2>3. Pourquoi nous traitons ces données (Finalités)</h2>
        <p>Nous traitons vos données pour les raisons suivantes, conformément au RGPD (Règlement Général sur la Protection des Données) :</p>
        <ul>
            <li>Exécution du contrat : Gérer votre licence, votre adhésion et les services sportifs choisis (Formules).</li>
            <li>Intérêt légitime : Assurer la gestion administrative, la communication interne et la sécurité des données.</li>
        </ul>

       

        <h2>4. Stockage des données</h2>
        <p>Vos données sont stockées de manière sécurisée sur le serveur d'hébergement du club, dans une base de données MySQL sécurisée et protégée par mot de passe (haché pour l'accès administrateur).</p>
        <p>Vos données sont conservées aussi longtemps que vous êtes licencié(e) au club et jusqu'à 3 ans après votre dernière adhésion, sauf obligation légale contraire.</p>

      

        <h2>5. Vos droits en matière de protection des données (RGPD)</h2>
        <p>Tout licencié dispose des droits suivants :</p>
        <ul>
            <li>Droit d'accès : Vous pouvez demander une copie de vos données personnelles.</li>
            <li>Droit de rectification : Vous pouvez demander que nous corrigions toute information que vous jugez inexacte.</li>
            <li>Droit à l'effacement : Vous pouvez demander l'effacement de vos données, sous certaines conditions.</li>
        </ul>
        <p>Pour exercer l'un de ces droits, veuillez contacter l'administrateur du club : [yanisafkour5@gmail.com].</p>
    </main>
</body>
</html>