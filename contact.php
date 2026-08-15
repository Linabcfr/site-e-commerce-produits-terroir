<?php
session_start();

try {
    $bdd = new PDO('mysql:host=localhost;dbname=messagerie;charset=utf8', 'root', '');
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    $_SESSION['message'] = "Erreur de connexion à la base de données.";
    $_SESSION['message_type'] = "error";
    header("Location: contact.php");
    exit();
}

if (isset($_POST['Envoyer'])) {
    if (!empty($_POST['nom']) && !empty($_POST['email']) && !empty($_POST['sujet']) && !empty($_POST['message'])) {
        $nom = htmlspecialchars($_POST['nom']);
        $email = htmlspecialchars($_POST['email']);
        $sujet = htmlspecialchars($_POST['sujet']);
        $message = nl2br(htmlspecialchars($_POST['message']));
        
        $insererMessage = $bdd->prepare('INSERT INTO messages(nom, email, sujet, message) VALUES(?, ?, ?, ?)');
        if ($insererMessage->execute([$nom, $email, $sujet, $message])) {
            $_SESSION['message'] = "Votre message a été envoyé avec succès ! 📩";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Erreur lors de l'envoi du message.";
            $_SESSION['message_type'] = "error";
        }
    } else {
        $_SESSION['message'] = "Veuillez remplir tous les champs.";
        $_SESSION['message_type'] = "error";
    }

    header("Location: contact.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Terroir Kabyle</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- En-tête identique à la page d'accueil -->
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
    </nav>

    <!-- Section Contact -->
    <section class="contact-section">
        <h2>📬 Contactez-Nous</h2>
        <div class="contact-container">
            <!-- Formulaire -->
            <div class="contact-form">
                <form method="POST">
                
    <input type="text" name="nom" placeholder="Votre nom" required>
    <input type="email" name="email" placeholder="Votre email" required>
    <input type="text" name="sujet" placeholder="Sujet" required>
    <textarea rows="5" name="message" placeholder="Message..." required></textarea>
    <button class="submit-btn" name="Envoyer">Envoyer</button>
    </form>
                
                <section id="messages"></section>
            </div>

            <!-- Infos + Carte -->
            <div class="contact-info">
                <p>📍 Rue des Oliviers, Tizi Ouzou</p>
                <p>📞 +213 550 12 34 56</p>
                <iframe src="https://maps.google.com/maps?q=Tizi%20Ouzou&t=&z=13&ie=UTF8&iwloc=&output=embed" 
                        style="border:0; width:100%; height:250px; border-radius:10px;">
                </iframe>
            </div>
        </div>
    </section>
    <?php if (!empty($_SESSION['message'])): ?>
    <div id="messageModal" class="modal-message">
        <div class="modal-message-content">
            <p><?= htmlspecialchars($_SESSION['message']); ?></p>
            <button class="message-close-btn" onclick="closeMessageModal()">Fermer</button>
        </div>
    </div>
    <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
<?php endif; ?>


    <!-- Pied de page identique -->
    <footer class="footer-container">
        <!-- ... même code que la page d'accueil ... -->
    </footer>
    <script>
function closeMessageModal() {
    document.getElementById('messageModal').style.display = 'none';
}
</script>


</body>
</html>