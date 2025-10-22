<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Administrateur - Omnes Immobilier</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div id="wrapper">
        <header>
            <img src="images/logo.png" alt="Logo Omnes Immobilier" id="logo">
            <h1>Omnes Immobilier</h1>
        </header>
        <section>
            <h2>Connexion Administrateur</h2>
            <form action="validate_login_admin.php" method="POST">
                <label for="prenom">Prénom:</label>
                <input type="text" id="prenom" name="prenom" required><br>

                <label for="nom">Nom:</label>
                <input type="text" id="nom" name="nom" required><br>

                <label for="email">Courriel:</label>
                <input type="email" id="email" name="email" required><br>

                <input type="submit" value="Connexion">
            </form>
        </section>
        <footer>
            <p>© 2024 Omnes Immobilier. Tous droits réservés.</p>
        </footer>
    </div>
</body>
</html>
