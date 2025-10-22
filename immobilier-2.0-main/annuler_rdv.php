<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['appointment_id'])) {
    $appointment_id = intval($_POST['appointment_id']);

    // Préparation de la requête de suppression
    $query = "DELETE FROM confirmed_appointments WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $appointment_id);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error: " . $stmt->error;  // Ajoutez ce message pour le débogage
    }

    $stmt->close();
    $conn->close();
} else {
    echo "invalid_request";
}
?>
