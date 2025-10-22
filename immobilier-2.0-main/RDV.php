<?php
session_start();
include 'db.php';

$confirmed_appointment = null;
$agent = null;
if (isset($_SESSION['confirmed_appointment_id'])) {
    $appointment_id = $_SESSION['confirmed_appointment_id'];
    $query = "SELECT * FROM confirmed_appointments WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $appointment_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $confirmed_appointment = $result->fetch_assoc();
        
        // Récupérer les informations de l'agent
        $agent_id = $confirmed_appointment['agent_id'];
        $query_agent = "SELECT * FROM agents WHERE agent_id = ?";
        $stmt_agent = $conn->prepare($query_agent);
        $stmt_agent->bind_param("i", $agent_id);
        $stmt_agent->execute();
        $result_agent = $stmt_agent->get_result();
        if ($result_agent->num_rows > 0) {
            $agent = $result_agent->fetch_assoc();
        }
        $stmt_agent->close();
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rendez-vous - Omnes Immobilier</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    function annulerRDV(appointmentId) {
        if (!confirm('Êtes-vous sûr de vouloir annuler ce rendez-vous ?')) return;

        $.ajax({
            type: 'POST',
            url: 'annuler_rdv.php',
            data: { appointment_id: appointmentId },
            success: function(response) {
                if (response.trim() === 'success') {
                    alert('Rendez-vous annulé avec succès.');
                    window.location.reload(); // Recharger la page pour mettre à jour l'affichage
                } else {
                    alert('Erreur lors de l\'annulation du rendez-vous: ' + response);
                }
            },
            error: function(xhr) {
                alert('Erreur technique: ' + xhr.status + ' - ' + xhr.statusText);
            }
        });
    }
    </script>
</head>
<body>
    <div id="wrapper">
        <header>
            <img src="images/logo.png" alt="Logo Omnes Immobilier" id="logo">
            <h1>Omnes Immobilier</h1>
        </header>
        <nav>    
            <ul>
                <li><a href="index.html">Accueil</a></li>
                <li><a href="parcourir.html">Tout Parcourir</a></li>
                <li><a href="recherche.html">Recherche</a></li>
                <li><a href="RDV.php">Rendez-vous</a></li>
                <li><a href="compte.html">Votre Compte</a></li>
            </ul>
        </nav>
        <section>
            <h2>Gérer vos rendez-vous</h2>
            <?php
            if ($confirmed_appointment && $agent) {
                echo "<h3>Rendez-vous confirmé</h3>";
                echo "<p><strong>Agent:</strong> " . htmlspecialchars($agent['agent_name']) . "</p>";
                echo "<p><strong>Spécialité:</strong> " . htmlspecialchars($agent['agent_specialty']) . "</p>";
                echo "<p><strong>Email:</strong> " . htmlspecialchars($agent['agent_email']) . "</p>";
                echo "<p><strong>Téléphone:</strong> " . htmlspecialchars($agent['agent_phone']) . "</p>";
                echo "<p><strong>Date:</strong> " . htmlspecialchars($confirmed_appointment['appointment_date']) . "</p>";
                echo "<p><strong>Heure:</strong> " . htmlspecialchars($confirmed_appointment['appointment_time']) . "</p>";
                // Bouton pour annuler le rendez-vous
                echo "<button onclick=\"annulerRDV('" . htmlspecialchars($confirmed_appointment['id']) . "')\" class='button'>Annuler le RDV</button>";
            } else {
                echo "<p>Aucun rendez-vous confirmé.</p>";
            }
            ?>
        </section>
        <footer>
            <p>© 2024 Omnes Immobilier. Tous droits réservés.</p>
        </footer>
    </div>
</body>
</html>
