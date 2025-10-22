<?php
// Connexion à la base de données
$conn = new mysqli("hostname", "username", "password", "database");

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Recevoir le nom de l'agent du formulaire
$agent_name = $conn->real_escape_string($_POST['agent_name']);

// Requête SQL pour supprimer l'agent par nom
$sql = "DELETE FROM agents WHERE agent_name = '$agent_name'";

if ($conn->query($sql) === TRUE) {
    echo "Agent supprimé avec succès.";
} else {
    echo "Erreur lors de la suppression de l'agent: " . $conn->error;
}

$conn->close();
?>
