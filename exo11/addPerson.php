<?php
// Récupérer les valeurs du formulaire slide 91
$nom = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];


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


// Construire la requête paramétrée slide 91
$sql = "INSERT INTO person (nom, prenom, points) VALUES ( :nom, :prenom, :points)";
$stmt = $pdo->prepare($sql);


// Exécution de la requête slide 92
$stmt->execute(["nom" => $nom, "prenom" => $prenom, "points" => $points]);

// Redirection slide 93
header("Location: PERSONS.php");
exit;
?>