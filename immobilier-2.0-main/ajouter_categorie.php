<?php
// Connexion à la base de données
$conn = new mysqli("hostname", "username", "password", "database");

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Recevoir les données du formulaire
$categorie_name = $conn->real_escape_string($_POST['categorie_name']);
$description = $conn->real_escape_string($_POST['description']);

// Requête SQL pour insérer les données
$sql = "INSERT INTO categories (categorie_name, description) VALUES ('$categorie_name', '$description')";

if ($conn->query($sql) === TRUE) {
    echo "Nouvelle catégorie ajoutée avec succès";
} else {
    echo "Erreur lors de l'ajout de la catégorie: " . $conn->error;
}

$conn->close();
?>
