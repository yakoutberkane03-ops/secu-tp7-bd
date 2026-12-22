<?php
// Configuration de la connexion au SGBD slide 81
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

// Data Source Name dsn (config du connecteur slide 80)
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port;


// Création d'une instance de la classe PDO pour puvoir se connecter au sjbd slide 82
$pdo = new PDO($dsn, $user, $password);

// Construire la requête slide 83
$stmt = $pdo->query("SELECT * FROM person");
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Persons</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>Result:</h1>
    <table border="1">
        <thead>
            <tr>
                <th class="col_number">N°</th>
                <th class="col_text">Nom</th>
                <th class="col_text">Prénom</th>
                <th class="col_number">Points</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $lignes = 0;
            $points = 0;
            // Récupérer et afficher les résultats slide 84
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                // Calculer le nombre de lignes et le total des points
                $lignes = $lignes + 1;
                $points = $points + $row["points"];
                ?>
                <tr>
                    <td><?php echo $row['id'] ?></td>
                    <td><?php echo $row['nom'] ?></td>
                    <td><?php echo $row['prenom'] ?></td>
                    <td><?php echo $row['points'] ?></td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>

    <!-- Résumé du tableau -->
    <div class="summary">
        <p id="p1"><?php echo $lignes; ?> ligne(s)</p>
        <p id="p3">Total point(s): <?php echo $points; ?></p>
    </div>

    <!-- Boutons de contrôle -->
    <div class="actions">
        <div class="controls">
            <a class="btn btn_console" href="dataJson.php">Console Tableau</a>
            <a class="btn btn_delete" href="formDelete.php">Supprimer</a>
            <a class="btn btn_edit" href="formUpdate.php">Modifier</a>
            <a class="btn btn_add" href="formAdd.php">Ajouter</a>
        </div>
    </div>

</body>

</html>