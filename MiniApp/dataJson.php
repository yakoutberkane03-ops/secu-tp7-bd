<?php
// Configuration de la connexion au SGBD slide 81
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

// Data Source Name (DSN)
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port;

// Création de la connexion
$pdo = new PDO($dsn, $user, $password);

// Récupérer les personnes
$sql = "SELECT * FROM PERSON";
$stmt = $pdo->prepare($sql);
$stmt->execute();

// Récupérer les résultats
$personnes = array();

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $personnes[] = $row;
}

// Afficher les données en JSON
echo json_encode($personnes);
?>
<a class="button cancel" href="index.php">Annuler</a>