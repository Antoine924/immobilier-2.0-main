<?php
session_start();

// Données d'authentification hardcodées
$validUsers = [
    "Quentin Lucas" => "quentin.lucas@edu.ece.fr"
];

$prenom = $_POST['prenom'];
$nom = $_POST['nom'];
$email = $_POST['email'];

$fullName = $prenom . " " . $nom;

// Vérifier si les informations fournies correspondent à un utilisateur valide
if (isset($validUsers[$fullName]) && $validUsers[$fullName] == $email) {
    // Connexion réussie
    $_SESSION['user_login'] = $email;
    // Redirection vers un tableau de bord admin ou une page sécurisée
    header("Location: admin.html");
    exit;
} else {
    // Échec de connexion
    echo "Identifiants incorrects. Veuillez réessayer.";
}
?>
