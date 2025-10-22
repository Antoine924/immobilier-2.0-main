<?php
// Connexion à la base de données
$conn = new mysqli("hostname", "username", "password", "database");

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Recevoir les données du formulaire
$prenom = $conn->real_escape_string($_POST['prenom']);
$nom = $conn->real_escape_string($_POST['nom']);
$email = $conn->real_escape_string($_POST['email']);

// Requête SQL pour insérer les données
$sql = "INSERT INTO agents (prenom, nom, email) VALUES ('$prenom', '$nom', '$email')";

if ($conn->query($sql) === TRUE) {
    echo "Nouvel agent ajouté avec succès";
} else {
    echo "Erreur: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
