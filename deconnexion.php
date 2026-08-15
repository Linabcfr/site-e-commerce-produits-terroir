<?php

session_start();

// Vérifier si une session existe
if (isset($_SESSION['user_id'])) {
    session_unset(); // Supprime les variables de session
    session_destroy(); // Détruit la session

    // Rediriger vers la page d'accueil
    header("Location: index.php"); // Change "index.php" par le nom de ta page d'accueil
    exit();
} else {
    header("Location: index.php"); // Rediriger même si l'utilisateur n'était pas connecté
    exit();
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
</head>
<body>
    <h1>Bienvenue sur votre espace client</h1>
    <p>Bonjour, <?php echo isset($_SESSION['pseudo']) ? $_SESSION['pseudo'] : "Utilisateur"; ?> !</p>

    <!-- Bouton de déconnexion -->
    <a href="deconnexion.php">
        <button>Se déconnecter</button>
    </a>
</body>
</html>
