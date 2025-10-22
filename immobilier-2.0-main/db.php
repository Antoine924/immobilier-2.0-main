<?php
// db.php
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "OmnesImmobilier";

// Crée une connexion
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifie la connexion
if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}
?>
