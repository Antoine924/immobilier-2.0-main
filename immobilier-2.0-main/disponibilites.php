<?php
include 'db.php'; // Assurez-vous que ce fichier contient vos informations de connexion à la base de données.

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Démarrer la session
session_start();

// Vérification et récupération de l'ID de l'agent
$agent_id = isset($_GET['agent_id']) ? intval($_GET['agent_id']) : 0;
if ($agent_id == 0) {
    echo "Agent ID invalide.";
    exit();
}

// Enregistrement d'un nouveau rendez-vous si un créneau a été sélectionné
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['selected_time']) && isset($_POST['selected_date'])) {
    $selected_time = $_POST['selected_time'];
    $selected_date = $_POST['selected_date'];

    // Préparation de la requête d'insertion du rendez-vous
    $sql_insert_appointment = "INSERT INTO confirmed_appointments (agent_id, appointment_date, appointment_time) VALUES (?, ?, ?)";
    $stmt_insert = $conn->prepare($sql_insert_appointment);
    $stmt_insert->bind_param("iss", $agent_id, $selected_date, $selected_time);
    if ($stmt_insert->execute()) {
        // Stocker l'ID du rendez-vous confirmé dans la session
        $_SESSION['confirmed_appointment_id'] = $stmt_insert->insert_id;
        // Rediriger vers la page RDV
        header("Location: rdv.php");
        exit();
    } else {
        echo "<p>Erreur lors de la confirmation du rendez-vous.</p>";
    }
    $stmt_insert->close();
}

// Récupérer les informations de l'agent
$sql_agent = "SELECT agent_name, agent_specialty FROM agents WHERE agent_id = ?";
$stmt = $conn->prepare($sql_agent);
$stmt->bind_param("i", $agent_id);
$stmt->execute();
$result_agent = $stmt->get_result();
$agent = $result_agent->fetch_assoc();

if (!$agent) {
    echo "Aucun agent trouvé avec cet ID.";
    exit();
}

// Récupérer les disponibilités de l'agent
$sql_availability = "SELECT available_date, available_time FROM availability WHERE agent_id = ? ORDER BY available_date, available_time";
$stmt = $conn->prepare($sql_availability);
$stmt->bind_param("i", $agent_id);
$stmt->execute();
$result_availability = $stmt->get_result();

$availability = [];
while ($row = $result_availability->fetch_assoc()) {
    $date = $row['available_date'];
    $time = $row['available_time'];
    if (!isset($availability[$date])) {
        $availability[$date] = [];
    }
    $availability[$date][] = $time;
}

$stmt->close();
$conn->close();

// Fonction pour générer un tableau de disponibilités
function generateAvailabilityTable($availability, $agent_id) {
    echo "<table class='availability-table'>";
    echo "<tr><th>Date</th><th>Heure</th><th>Action</th></tr>";
    foreach ($availability as $date => $timesArray) {
        foreach ($timesArray as $time) {
            echo "<tr><td>" . htmlspecialchars($date) . "</td><td>" . htmlspecialchars($time) . "</td>";
            echo "<td><form method='POST'><input type='hidden' name='selected_date' value='" . htmlspecialchars($date) . "'><input type='hidden' name='selected_time' value='" . htmlspecialchars($time) . "'><input type='submit' value='Réserver' class='btn-reserve'></form></td></tr>";
        }
    }
    echo "</table>";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disponibilités - Omnes Immobilier</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        header {
            background-color: #007BFF;
            color: white;
            padding: 10px 20px;
            text-align: center;
        }
        .availability-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        .availability-table th, .availability-table td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        .availability-table th {
            background-color: #007BFF;
            color: white;
        }
        .btn-reserve {
            padding: 5px 10px;
            background-color: green;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-reserve:hover {
            background-color: darkgreen;
        }
    </style>
</head>
<body>
    <header>
        <h1>Disponibilités de <?= htmlspecialchars($agent['agent_name']) ?></h1>
        <h2>Spécialité: <?= htmlspecialchars($agent['agent_specialty']) ?></h2>
    </header>
    <?php generateAvailabilityTable($availability, $agent_id); ?>
</body>
</html>
