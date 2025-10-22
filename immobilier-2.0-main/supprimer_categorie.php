<?php
// Connexion à la base de données
$conn = new mysqli("hostname", "username", "password", "database");

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Recevoir le nom de la catégorie du formulaire
$categorie_name = $conn->real_escape_string($_POST['categorie_name']);

// Requête SQL pour supprimer la catégorie par nom
$sql = "DELETE FROM categories WHERE categorie_name = '$categorie_name'";

if ($conn->query($sql) === TRUE) {
    $message = urlencode("La catégorie a été supprimée avec succès.");
    header("Location: admin.html?success=$message");
} else {
    $message = urlencode("Erreur lors de la suppression de la catégorie: " . $conn->error);
    header("Location: admin.html?error=$message");
}

$conn->close();
?>
