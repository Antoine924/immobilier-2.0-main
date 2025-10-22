<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $agent_id = $_POST['agent_id'];
    $communication_type = $_POST['communication_type'];

    // Récupérer les informations de l'agent
    $query_agent = "SELECT * FROM agents WHERE agent_id = ?";
    $stmt_agent = $conn->prepare($query_agent);
    $stmt_agent->bind_param("i", $agent_id);
    $stmt_agent->execute();
    $result_agent = $stmt_agent->get_result();
    $agent = $result_agent->fetch_assoc();
    $stmt_agent->close();

    // En fonction du type de communication, vous pouvez rediriger l'utilisateur vers différentes actions
    switch ($communication_type) {
        case 'text':
            // Exemple: Rediriger vers une application de messagerie
            header("Location: sms:{$agent['agent_phone']}");
            break;
        case 'audio':
            // Exemple: Rediriger vers une application d'appel audio
            header("Location: tel:{$agent['agent_phone']}");
            break;
        case 'video':
            // Exemple: Rediriger vers une application de vidéoconférence
            // Vous pouvez personnaliser cela pour votre application spécifique
            header("Location: video_call_app_url?agent_id={$agent_id}");
            break;
        case 'email':
            // Exemple: Rediriger vers l'application de messagerie
            header("Location: mailto:{$agent['agent_email']}");
            break;
        default:
            echo "Type de communication non supporté.";
            break;
    }
}
?>
