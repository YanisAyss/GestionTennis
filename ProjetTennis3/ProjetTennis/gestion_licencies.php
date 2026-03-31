<?php
// FICHIER : gestion_licencies.php (AVEC RECHERCHE ET PAGINATION)
require_once 'includes/auth.php';
require_once 'database.php';

require_login();
$isAdmin = is_admin();
$hideSensitive = is_lecteur_only();

$erreur_bdd = null;

// --- Paramètres de Pagination ---
$limite_par_page = 10; // Nombre de licenciés affichés par page
$page_actuelle = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$page_actuelle = $page_actuelle ?: 1; 

$offset = ($page_actuelle - 1) * $limite_par_page; // Calcul de l'offset SQL

// --- Paramètres de Recherche ---
$terme_recherche = htmlspecialchars(trim($_GET['recherche'] ?? '')); 
$conditions_where = "";
$params = []; // Tableau pour stocker les paramètres de RECHERCHE

if (!empty($terme_recherche)) {
    // La recherche se fait sur le Nom, Prénom, Email OU Numéro de Licence
    $conditions_where = " WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR numero_licence LIKE ?";
    $like_term = '%' . $terme_recherche . '%';
    // On ajoute le terme 4 fois pour les 4 conditions
    $params = [$like_term, $like_term, $like_term, $like_term]; 
}


// ----------------------------------------------------
// 2. RÉCUPÉRATION DU NOMBRE TOTAL DE LICENCIÉS (pour la pagination)
// ----------------------------------------------------
try {
    // On compte le total des licenciés AVEC le filtre de recherche s'il y en a un
    $sql_count = "SELECT COUNT(*) FROM Licencie" . $conditions_where;
    $stmt_count = $pdo->prepare($sql_count);
    $stmt_count->execute($params);
    $total_licencies = $stmt_count->fetchColumn();

    $total_pages = ceil($total_licencies / $limite_par_page);

} catch (PDOException $e) {
    $erreur_bdd = "Erreur lors du comptage des licenciés : " . $e->getMessage();
    $total_licencies = 0;
    $total_pages = 0;
}


// ----------------------------------------------------
// 3. RÉCUPÉRATION DES DONNÉES (READ avec LIMIT, OFFSET et WHERE)
// ----------------------------------------------------
$licencies = [];
if (empty($erreur_bdd) && $total_licencies > 0) {
    try {
        // Sélectionne les champs que tu utilises
        $sql = "SELECT id_licencie, numero_licence, nom, prenom, email, telephone, date_naissance, date_adhesion FROM Licencie" 
               . $conditions_where 
               . " ORDER BY nom ASC LIMIT ? OFFSET ?";
        
        $stmt = $pdo->prepare($sql);
        
        $param_index = 1; 

        // 1. On bind d'abord les paramètres de RECHERCHE (si $terme_recherche n'est pas vide)
        if (!empty($terme_recherche)) {
            // Dans ce cas, nous avons 4 paramètres de recherche ($params contient 4 valeurs)
            for ($i = 0; $i < count($params); $i++) {
                $stmt->bindValue($param_index++, $params[$i], PDO::PARAM_STR);
            }
        }
        
        // 2. On bind la LIMIT et l'OFFSET en tant qu'ENTIERS (CORRECTION DE L'ERREUR 1064)
        $stmt->bindValue($param_index++, $limite_par_page, PDO::PARAM_INT);
        $stmt->bindValue($param_index, $offset, PDO::PARAM_INT);
        
        // Exécution de la requête
        $stmt->execute(); 
        $licencies = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $erreur_bdd = "⚠️ Erreur lors de la récupération des licenciés : " . $e->getMessage();
        $licencies = []; 
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Licenciés - TennisClub Admin</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <header>
        <h1>Gestion des Licenciés</h1>
        <p><a href="dashboard.php">Retour au Tableau de Bord</a> | <a href="logout.php">Déconnexion</a></p>
    </header>

    <main>
        
        <?php 
        // AFFICHER LES MESSAGES DE STATUT (Suite à une action de CRUD)
        if (isset($_GET['statut'])) {
            $statut = $_GET['statut'];
            $message = '';
            $messageClass = 'message-success';

            if ($statut == 'success' || $statut == 'ajout_ok') {
                $message = "✅ L'opération a été effectuée avec succès.";
            } elseif ($statut == 'non_trouve') {
                $message = "⚠️ Erreur : L'élément n'a pas été trouvé ou a déjà été traité.";
                $messageClass = 'message-error';
            } elseif ($statut == 'erreur_fk') {
                $message = "❌ Impossible de supprimer : ce licencié est encore inscrit à une Formule. Désinscrivez-le d'abord.";
                $messageClass = 'message-error';
            } elseif ($statut == 'erreur_id' || $statut == 'erreur_bdd') {
                $message = "❌ Une erreur est survenue lors de l'opération de la base de données.";
                $messageClass = 'message-error';
            }
            
            // Affichage du message
            if ($message) {
                echo "<div class=\"$messageClass\">$message</div>";
            }
        }
        ?>
        
        <?php if (isset($erreur_bdd)): ?>
            <p style="color: red;">⚠️ <?php echo $erreur_bdd; ?></p>
        <?php endif; ?>

        <h2>Liste des Licenciés (Total : <?php echo $total_licencies ?? 0; ?>)</h2>

        <form method="GET" action="gestion_licencies.php" style="margin-bottom: 20px;">
            <input type="text" name="recherche" placeholder="Rechercher Nom, Prénom, Email ou Licence..." 
                   value="<?php echo htmlspecialchars($terme_recherche); ?>" style="padding: 5px; width: 350px;">
            <button type="submit" style="padding: 5px;">Rechercher</button>
            <?php if (!empty($terme_recherche)): ?>
                <a href="gestion_licencies.php" style="margin-left: 10px; color: red;">❌ Annuler la recherche</a>
            <?php endif; ?>
        </form>
        
<p style="display: flex; gap: 10px;">
    <?php if ($isAdmin): ?>
    <a href="ajouter_licencie.php" class="button" style="background-color: #007bff; color: white;">
        + Ajouter un Licencié
    </a>
    <?php endif; ?>
    <a href="exporter_licencies.php" class="button" style="background-color: #28a745; color: white;">
        ⬇️ Exporter au format CSV
    </a>
</p>
        <?php if (count($licencies) > 0): ?>
            <table border="1" style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <thead>
                    <tr style="background-color: #f2f2f2;">
                        <th>N° Licence</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <?php if (!$hideSensitive): ?>
                        <th>Email</th>
                        <?php endif; ?>
                        <th>Téléphone</th>
                        <?php if (!$hideSensitive): ?>
                        <th>Date de Naissance</th>
                        <?php endif; ?>
                        <th>Date d'Adhésion</th>
                        <?php if ($isAdmin): ?>
                        <th>Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($licencies as $licencie): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($licencie['numero_licence']); ?></td>
                        <td><?php echo htmlspecialchars($licencie['nom']); ?></td>
                        <td><?php echo htmlspecialchars($licencie['prenom']); ?></td>
                        <?php if (!$hideSensitive): ?>
                        <td><?php echo htmlspecialchars($licencie['email']); ?></td>
                        <?php endif; ?>
                        <td><?php echo htmlspecialchars($licencie['telephone']); ?></td>
                        <?php if (!$hideSensitive): ?>
                        <td><?php echo htmlspecialchars($licencie['date_naissance'] ?? 'N/A'); ?></td>
                        <?php endif; ?>
                        <td><?php echo htmlspecialchars($licencie['date_adhesion'] ?? 'N/A'); ?></td>
                        <?php if ($isAdmin): ?>
                        <td>
                            <a href="modifier_licencie.php?id=<?php echo $licencie['id_licencie']; ?>">Modifier</a> |
                            <a href="supprimer_licencie.php?id=<?php echo $licencie['id_licencie']; ?>" onclick="return confirm('Confirmer la suppression ?');">Supprimer</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="margin-top: 20px; text-align: center;">
                <?php 
                $query_params = '';
                if (!empty($terme_recherche)) {
                    $query_params = '&recherche=' . urlencode($terme_recherche);
                }

                if ($total_pages > 1) {
                    echo "<span style='margin-right: 15px;'>Page : </span>";
                    for ($i = 1; $i <= $total_pages; $i++): 
                        $style = ($i == $page_actuelle) ? 'background-color: #007bff; color: white; border: 1px solid #007bff;' : 'border: 1px solid #ccc; color: #333;';
                ?>
                    <a href="gestion_licencies.php?page=<?php echo $i . $query_params; ?>" 
                       style="padding: 8px 12px; margin: 0 5px; text-decoration: none; border-radius: 4px; <?php echo $style; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php 
                    endfor; 
                }
                ?>
            </div>
            <?php else: ?>
            <p>Aucun licencié trouvé. <?php echo !empty($terme_recherche) ? 'Veuillez ajuster votre recherche.' : 'Ajoutez-en un pour commencer !'; ?></p>
        <?php endif; ?>
    </main>
</body>
</html>