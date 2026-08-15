<?php
session_start();

try {
    $bdd = new PDO('mysql:host=localhost;dbname=terroirbd;charset=utf8', 'root', '');
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    $_SESSION['message'] = "Erreur de connexion à la base de données.";
    $_SESSION['message_type'] = "error";
    header("Location: connexion.php");
    exit();
}

if (isset($_POST['envoi'])) {
    if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['mdp'])) {
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $mdp = sha1($_POST['mdp']);

        // Vérification utilisateur
        $query = $bdd->prepare('SELECT * FROM clients WHERE nom = ? AND prenom = ? AND mot_de_passe = ?');
        if ($query) {
            $query->execute([$nom, $prenom, $mdp]);
            if ($query->rowCount() > 0) {
                $user = $query->fetch();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nom'] = $user['nom'];
                $_SESSION['prenom'] = $user['prenom'];

                $_SESSION['message'] = "Connexion réussie ! Bienvenue 🎉";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Identifiants incorrects. Veuillez réessayer.";
                $_SESSION['message_type'] = "error";
            }
        } else {
            $_SESSION['message'] = "Erreur lors de la requête SQL.";
            $_SESSION['message_type'] = "error";
        }
    } else {
        $_SESSION['message'] = "Veuillez remplir tous les champs.";
        $_SESSION['message_type'] = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Terroir Kabyle</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="header-container">
        <div class="logo">
            <a href="page d'acceuil.php">
                <img src="Logo.png" alt="Logo">
            </a>
        </div>
        <div class="icons-container">
            <div class="search-bar">
                <form action="" method="get">
                    <input type="text" name="q" placeholder="Rechercher">
                    <button type="submit"><img src="Recherche.png" alt="Rechercher"></button>
                </form>
            </div>
            <div class="auth-panier">
                <a href="connexion.php"><img src="Compte.png" alt="Compte"></a>
                <a href="panier.php"><img src="Panier.png" alt="Panier"></a>
            </div>
        </div>
    </header>

   <!-- Barre de navigation centrée -->
<nav class="megamenu">
    <ul class="megamenu__nav-items">
        <li class="megamenu__nav-item"><a class="megamenu__nav-link" href="page d'acceuil.php">Accueil</a></li>
        <li class="megamenu__nav-item"><a class="megamenu__nav-link" href="Nos produits.php">Nos Produits</a></li>
        <li class="megamenu__nav-item"><a class="megamenu__nav-link" href="Contact.php">Contact</a></li>
        <li class="megamenu__nav-item"><a class="megamenu__nav-link" href="FAQ.php">FAQ</a></li>
    </ul>
</nav>
    <div class="form-container">
    <h2>Connexion</h2>
    <form method="POST" action="connexion.php">
        <input type="text" name="nom" placeholder="Votre nom" required>
        <input type="text" name="prenom" placeholder="Votre prénom" required>
        <input type="password" name="mdp" placeholder="Votre mot de passe" required>
        <button type="submit" name="envoi">Se connecter</button>
    </form>
</div>
<?php if (!empty($_SESSION['message'])): ?>
    <div id="loginModal" class="login-modal">
        <div class="login-modal-content">
            <p><?= htmlspecialchars($_SESSION['message']); ?></p>
            <button class="login-close-btn" onclick="closeLoginModal()">Fermer</button>
        </div>
    </div>
    <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
<?php endif; ?>
<script>
function closeLoginModal() {
    document.getElementById('loginModal').style.display = 'none';
}
</script>


</body>
</html>

