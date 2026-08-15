<?php
session_start();

try {
    $bdd = new PDO('mysql:host=localhost;dbname=terroirbd;charset=utf8', 'root', '');
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}

// Vérifier si une recherche est faite
if (isset($_GET['q']) && !empty($_GET['q'])) {
    $search = htmlspecialchars($_GET['q']);
    $query = $bdd->prepare("SELECT * FROM produits WHERE nom LIKE ?");
    $query->execute(["%" . $search . "%"]);
    
    $_SESSION['search_results'] = $query->fetchAll(PDO::FETCH_ASSOC);
    $_SESSION['search_query'] = $search;
}
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits du Terroir Kabyle</title>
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
    <form method="GET" action="Nos produits.php">
        <input type="text" name="q" placeholder="Rechercher un produit..." required>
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



    <section class="products-container">
        <!-- Huile d'olive artisanale -->
        <div class="product">
            <img src="ChatGPT Image 3 avr. 2025, 22_42_12.png" alt="Huile d'Olive Extra Vierge">
            <h3>Huile d'Olive Extra Vierge</h3>
            <p class="description">Pressée à froid, issue des oliveraies kabyles.</p>
            <p class="price">2000 DZD</p>
            <form action="panier.php" method="POST">
    <input type="hidden" name="nom" value="Huile d'Olive Extra Vierge">
    <input type="hidden" name="prix" value="2000">
    <input type="hidden" name="quantite" value="1">
    <button type="submit" class="add-to-cart">🛒Ajouter au Panier</button>
</form>


        </div>

        <!-- Miel pur de montagne -->
        <div class="product">
            <img src="un miel.png" alt="Miel de Montagne">
            <h3>Miel de Montagne</h3>
            <p class="description">Récolté naturellement dans les montagnes kabyles.</p>
            <p class="price">1800 DZD</p>
             <form action="panier.php" method="POST">
    <input type="hidden" name="nom" value="miel de montagne">
    <input type="hidden" name="prix" value="1800">
    <input type="hidden" name="quantite" value="1">
    <button type="submit" class="add-to-cart">🛒Ajouter au Panier</button>
            </form>
        </div>

        <!-- Figues séchées naturelles -->
        <div class="product">
            <img src="figues sechees.png" alt="Figues Séchées">
            <h3>Figues Séchées</h3>
            <p class="description">Séché au soleil, parfait pour une alimentation saine.</p>
            <p class="price">900 DZD</p>
              <form action="panier.php" method="POST">
    <input type="hidden" name="nom" value="figues séchées">
    <input type="hidden" name="prix" value="900">
    <input type="hidden" name="quantite" value="1">
    <button type="submit" class="add-to-cart">🛒Ajouter au Panier</button>
            </form>
            
        </div>

        <!-- Thym sauvage récolté à la main -->
        <div class="product">
            <h3>Thym Sauvage</h3>
            <img src="thym.png" alt="Thym Sauvage">
            <p class="description">Cueilli à la main, idéal en infusion.</p>
            <p class="price">500 DZD</p>
             <form action="panier.php" method="POST">
    <input type="hidden" name="nom" value="thym sauvage">
    <input type="hidden" name="prix" value="500">
    <input type="hidden" name="quantite" value="1">
    <button type="submit" class="add-to-cart">🛒Ajouter au Panier</button>
</form>
        </div>

        <!-- Vinaigre artisanal -->
        <div class="product">
            <img src="artisanal vinegar.png" alt="Vinaigre de Kabylie">
            <h3>Vinaigre Artisanal</h3>
            <p class="description">Fabriqué selon une recette traditionnelle.</p>
            <p class="price">1200 DZD</p>
             <form action="panier.php" method="POST">
    <input type="hidden" name="nom" value="vinaigre artisanal">
    <input type="hidden" name="prix" value="1200">
    <input type="hidden" name="quantite" value="1">
    <button type="submit" class="add-to-cart">🛒Ajouter au Panier</button>
</form>
        </div>

        <!-- Olives marinées artisanales -->
        <div class="product">
            <img src="olives marinees.png" alt="Olives Marinées">
            <h3>Olives Marinées</h3>
            <p class="description">Olives savoureuses préparées selon les méthodes traditionnelles.</p>
            <p class="price">1000 DZD</p>
                   <form action="panier.php" method="POST">
    <input type="hidden" name="nom" value="olives marinées artisanales">
    <input type="hidden" name="prix" value="1000">
    <input type="hidden" name="quantite" value="1">
    <button type="submit" class="add-to-cart">🛒Ajouter au Panier</button>
</form>
        </div>

        <!-- Semoule kabyle -->
        <div class="product">
            <img src="semoule.png" alt="Semoule Kabyle">
            <h3>Semoule Kabyle</h3>
            <p class="description">Fine et légère, parfaite pour préparer du couscous kabyle.</p>
            <p class="price">700 DZD</p>
                    <form action="panier.php" method="POST">
    <input type="hidden" name="nom" value="semoule kabyle">
    <input type="hidden" name="prix" value="700">
    <input type="hidden" name="quantite" value="1">
    <button type="submit" class="add-to-cart">🛒Ajouter au Panier</button>
</form>

        </div>

        <!-- Épices kabyles -->
        <div class="product">
            <img src="traditional spices.png" alt="Épices Kabyles">
            <h3>Épices Traditionnelles</h3>
            <p class="description">Mélange authentique d’épices pour sublimer vos plats.</p>
            <p class="price">850 DZD</p>
                    <form action="panier.php" method="POST">
    <input type="hidden" name="nom" value="epices">
    <input type="hidden" name="prix" value="850">
    <input type="hidden" name="quantite" value="1">
    <button type="submit" class="add-to-cart">🛒Ajouter au Panier</button>
</form>
        </div>

        <!-- Tisanes aux plantes locales -->
        <div class="product">
            <img src="tisane.png" alt="Tisane aux Plantes">
            <h3>Tisane aux Plantes Kabyles</h3>
            <p class="description">Mélange de plantes médicinales kabyles pour infusion.</p>
            <p class="price">600 DZD</p>
                    <form action="panier.php" method="POST">
    <input type="hidden" name="nom" value="tisane aux plantes">
    <input type="hidden" name="prix" value="600">
    <input type="hidden" name="quantite" value="1">
    <button type="submit" class="add-to-cart">🛒Ajouter au Panier</button>
</form>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 - Terroir Kabyle. Tous droits réservés.</p>
    </footer>
  <?php if (!empty($_SESSION['search_results'])): ?>
    <div id="searchModal" class="search-modal">
        <div class="search-modal-content">
            <h2>Résultats pour : <?= htmlspecialchars($_SESSION['search_query']); ?></h2>

            <div class="product-grid">
                <?php foreach ($_SESSION['search_results'] as $produit): ?>
                    <div class="product-card">
                        <h3><?= htmlspecialchars($produit['nom']); ?></h3>
                        <p><strong>Prix :</strong> <?= number_format($produit['prix'], 2); ?> DZD</p>
                        <p><strong>Stock :</strong> <?= intval($produit['stock']); ?></p>
                        
                        <!-- Bouton qui envoie les données vers panier.php -->
                        <form method="POST" action="panier.php">
                            <input type="hidden" name="nom" value="<?= htmlspecialchars($produit['nom']); ?>">
                            <input type="hidden" name="prix" value="<?= $produit['prix']; ?>">
                            <input type="hidden" name="image" value="<?= htmlspecialchars($produit['image']); ?>">
                            <input type="hidden" name="quantite" value="1">
                            <button type="submit" class="add-to-cart">🛒 Ajouter au Panier</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <button class="search-close-btn" onclick="closeSearchModal()">Fermer</button>
        </div>
    </div>
    <?php unset($_SESSION['search_results']); unset($_SESSION['search_query']); ?>
<?php endif; ?>


<script>
function closeSearchModal() {
    document.getElementById('searchModal').style.display = 'none';
}
</script>


</body>
</html>
