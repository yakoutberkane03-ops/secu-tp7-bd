<?php
// Récupérer les valeurs du formulaire
$id = $_POST["valId"];

// Configuration de la connexion au SGBD slide 103
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

// Data Source Name (DSN)slide 103
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port;

// Création d'une instance de la classe PDO slide 103
$pdo = new PDO($dsn, $user, $password);

// Construire la requête paramétrée slide 103
$sql = "DELETE FROM PERSON WHERE id=:id";
$stmt = $pdo->prepare($sql);

// Exécution de la requête slide 103
$stmt->execute(["id" => $id]);

header('location: PERSONS.php');
exit;
?>