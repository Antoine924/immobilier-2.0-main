<?php
include 'db.php';  // Connexion à la base de données.

header('Content-Type: text/html; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['keyword'])) {
    $keyword = '%' . $conn->real_escape_string($_POST['keyword']) . '%';

    $sql = "SELECT * FROM agents WHERE agent_name LIKE ? OR agent_description LIKE ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ss", $keyword, $keyword);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            echo "<p>Résultats de la recherche pour '" . htmlspecialchars($_POST['keyword']) . "':</p>";
            while ($row = $result->fetch_assoc()) {
                echo "<div class='agent-card'>";
                echo "<img src='images/agents/" . htmlspecialchars($row["agent_photo"]) . "' alt='Photo de " . htmlspecialchars($row["agent_name"]) . "' style='width:100px; height:100px;'>";
                echo "<p><strong>Nom:</strong> " . htmlspecialchars($row["agent_name"]) . "</p>";
                echo "<p><strong>Email:</strong> " . htmlspecialchars($row["agent_email"]) . "</p>";
                echo "<p><strong>Téléphone:</strong> " . htmlspecialchars($row["agent_phone"]) . "</p>";
                echo "<button onclick=\"window.location.href='RDV.php?agent_id=" . $row["agent_id"] . "'\" class='button'>Prendre Rendez-vous</button>";
                echo "</div>";
            }
        } else {
            echo "<p>Aucun agent trouvé avec le mot-clé '" . htmlspecialchars($_POST['keyword']) . "'.</p>";
        }
        $stmt->close();
    } else {
        echo "Erreur de préparation de la requête : " . $conn->error;
    }
} else {
    echo "<p>Utilisez le formulaire de recherche pour trouver des agents.</p>";
}
?>