<?php
session_start();

try {
    $bdd = new PDO('mysql:host=localhost;dbname=terroirbd;charset=utf8', 'root', '');
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    $_SESSION['message'] = "Erreur de connexion à la base de données.";
    $_SESSION['message_type'] = "error";
    header("Location: inscription.php");
    exit();
}

if (isset($_POST['envoi'])) {
    if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['email']) && !empty($_POST['mot_de_passe']) && !empty($_POST['telephone'])) {
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $email = htmlspecialchars($_POST['email']);
        $telephone = htmlspecialchars($_POST['telephone']);
        $mot_de_passe = sha1($_POST['mot_de_passe']);

        $checkEmail = $bdd->prepare('SELECT * FROM clients WHERE email = ?');
        $checkEmail->execute(array($email));
        
        if ($checkEmail->rowCount() > 0) {
            $_SESSION['message'] = "Erreur : cet email est déjà utilisé.";
            $_SESSION['message_type'] = "error";
            header("Location: inscription.php");
            exit();
        } else {
            $insertUser = $bdd->prepare("INSERT INTO clients(nom, prenom, email, mot_de_passe, telephone) VALUES(?, ?, ?, ?, ?)");
            
            if ($insertUser->execute(array($nom, $prenom, $email, $mot_de_passe, $telephone))) {
                $_SESSION['message'] = "Inscription réussie ! Bienvenue 🎉";
                $_SESSION['message_type'] = "success";
                header("Location: inscription.php"); // Rediriger vers la même page pour afficher la modale
                exit();
            } else {
                $_SESSION['message'] = "Erreur lors de l'enregistrement.";
                $_SESSION['message_type'] = "error";
                header("Location: inscription.php");
                exit();
            }
        }
    } else {
        $_SESSION['message'] = "Veuillez compléter tous les champs.";
        $_SESSION['message_type'] = "error";
        header("Location: inscription.php");
        exit();
    }
}

// Récupération du message pour l'afficher dans la boîte modale
$message = $_SESSION['message'] ?? "";
$messageType = $_SESSION['message_type'] ?? "";

// On ne supprime pas immédiatement le message, pour que la boîte modale puisse s'afficher
?>




<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits du Terroir - Accueil</title>
    <link rel="stylesheet" href="styles.css">

</head>
<body>
    <header class="header-container">
        <div class="logo">
            <a href="">
                <img src="Logo.png" alt="Logo Produits du Terroir">
            </a>
        </div>
        </nav> 
           
 <!-- Conteneur des icônes -->
 <div class="icons-container">
    <!-- Barre de recherche à droite -->
    <div class="search-bar">
    <form method="GET" action="Nos produits.php">
        <input type="text" name="q" placeholder="Rechercher un produit...">
        <button type="submit"><img src="Recherche.png" alt="Rechercher"></button>
    </form>
</div>

    <div class="auth-panier">
        <a href="connexion.php">
            <img src="Compte.png" alt="Mon compte">
        </a>
        <a href="panier.php">
            <img src="Panier.png" alt="Panier">
        </a>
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

<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
</head>
<section class="inscription-section">
    <div class="form-box">
        <h2>Inscription</h2>
        <form method="POST" action="inscription.php">
            <div class="input-group">
                <label for="nom">Nom :</label>
                <input type="text" id="nom" name="nom" required>
            </div>

            <div class="input-group">
                <label for="prenom">Prénom :</label>
                <input type="text" id="prenom" name="prenom" required>
            </div>

            <div class="input-group">
                <label for="email">Email :</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="input-group">
                <label for="mot_de_passe">Mot de passe :</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required>
            </div>

           

            <div class="input-group">
                <label for="telephone">Téléphone :</label>
                <input type="tel" id="telephone" name="telephone" required>
            </div>

            <button type="submit" name="envoi">S'inscrire</button>
        </form>
    </div>
</section>

<?php if (!empty($message)): ?>
    <div id="messageModal" class="modal">
        <div class="modal-content">
            <p><?= htmlspecialchars($message); ?></p>
            <button class="close-btn" onclick="closeModal()">Fermer</button>
        </div>
    </div>
<?php endif; ?>
<script>
function closeModal() {
    document.getElementById('messageModal').style.display = 'none';
}
</script>


</body>
</html>



</body>
</html>
