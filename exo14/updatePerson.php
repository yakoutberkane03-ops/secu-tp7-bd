<?php
// Récupérer les valeurs du formulaire slide 98
$id = $_POST["valId"];
$nom = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// Configuration de la connexion au SGBD slide 98
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

// Data Source Name dsn (config du connecteur slide 98)
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port;

// Création d'une instance de la classe PDO pour puvoir se connecter au sjbd slide 98
$pdo = new PDO($dsn, $user, $password);

// Construire la requête paramétrée slide 98
$sql = "UPDATE PERSON SET nom=:nom, prenom=:prenom, points=:points WHERE id=:id";
$stmt = $pdo->prepare($sql);

// Exécution de la requête slide 99
$stmt->execute(["id" => $id, "nom" => $nom, "prenom" => $prenom, "points" => $points]);

header('Location: PERSONS.php');
exit;
?>