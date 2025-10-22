<?php
include 'db.php'; // Assurez-vous que ce fichier contient vos informations de connexion à la base de données.

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Si un rendez-vous est confirmé
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm'])) {
    $agent_id = $_POST['agent_id'];
    $available_date = $_POST['available_date'];
    $available_time = $_POST['available_time'];
    
    // Insérer le rendez-vous confirmé dans la table des rendez-vous
    $sql_insert = "INSERT INTO confirmed_appointments (agent_id, appointment_date, appointment_time) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql_insert);
    $stmt->bind_param("iss", $agent_id, $available_date, $available_time);
    if ($stmt->execute()) {
        // Stocker l'ID du rendez-vous dans la session
        $_SESSION['confirmed_appointment_id'] = $conn->insert_id;
        header("Location: rdv.php"); // Rediriger vers la page des rendez-vous
        exit();
    } else {
        echo "Erreur lors de la confirmation du rendez-vous: " . $conn->error;
    }
    $stmt->close();
}

// Vérifier si une catégorie est spécifiée dans l'URL
$category = isset($_GET['category']) ? $_GET['category'] : 'Immobilier Résidentiel';

// Debug: Afficher la catégorie reçue
echo "Catégorie reçue: " . htmlspecialchars($category) . "<br>";

// Récupérer les agents et leurs coordonnées étendues en fonction de la spécialité
$sql_agents = "SELECT agent_id, agent_name, agent_email, agent_phone, agent_photo, agent_specialty, agent_cv, work_days FROM agents WHERE agent_specialty = ?";
$stmt = $conn->prepare($sql_agents);
$stmt->bind_param("s", $category);
$stmt->execute();
$result_agents = $stmt->get_result();

// Debug: Afficher le nombre de résultats trouvés
echo "Nombre d'agents trouvés: " . $result_agents->num_rows . "<br>";

if ($result_agents->num_rows > 0) {
    while ($agent = $result_agents->fetch_assoc()) {
        echo "Agent trouvé: " . $agent["agent_name"] . " - Spécialité: " . $agent["agent_specialty"] . "<br>";
    }
} else {
    echo "Aucun agent trouvé pour cette catégorie.<br>";
}

// Réinitialiser le pointeur du résultat pour réutiliser le jeu de résultats
$result_agents->data_seek(0);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prendre Rendez-vous - Omnes Immobilier</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div id="wrapper">
        <header>
            <img src="images/logo.png" alt="Logo Omnes Immobilier" id="logo">
            <h1>Prendre Rendez-vous</h1>
        </header>
        <nav>   
            <ul>
                <li><a href="index.html">Accueil</a></li>
                <li><a href="parcourir.html">Tout Parcourir</a></li>
                <li><a href="recherche.html">Recherche</a></li>
                <li><a href="rendezvous.php">Rendez-vous</a></li>
                <li><a href="compte.html">Votre Compte</a></li>
            </ul>
        </nav>
        <section id="content">
            <h2>Agents Disponibles pour Rendez-Vous - <?= htmlspecialchars($category) ?></h2>
            <?php
            if ($result_agents && $result_agents->num_rows > 0) {
                while ($agent = $result_agents->fetch_assoc()) {
                    echo "<div class='agent-card'>";
                    echo "<img src='" . $agent["agent_photo"] . "' alt='Photo de " . $agent["agent_name"] . "'>";
                    echo "<p><strong>Nom:</strong> " . $agent["agent_name"] . "</p>";
                    echo "<p><strong>Email:</strong> " . $agent["agent_email"] . "</p>";
                    echo "<p><strong>Téléphone:</strong> " . $agent["agent_phone"] . "</p>";
                    echo "<p><strong>Spécialité:</strong> " . $agent["agent_specialty"] . "</p>";
                    echo "<p><strong>CV:</strong> <a href='" . $agent["agent_cv"] . "'>Voir le CV</a></p>";
                    echo "<p><strong>Jours de travail:</strong> " . $agent["work_days"] . "</p>";
                    echo "<button onclick=\"location.href='disponibilites.php?agent_id=" . $agent["agent_id"] . "'\">Voir les disponibilités</button>";
                    echo "</div>";
                }
            } else {
                echo "<p>Aucun agent trouvé pour cette catégorie.</p>";
            }
            $stmt->close();
            $conn->close();
            ?>
        </section>
        <footer>
            <p>© 2024 Omnes Immobilier. Tous droits réservés.</p>
        </footer>
    </div>
</body>
</html>
