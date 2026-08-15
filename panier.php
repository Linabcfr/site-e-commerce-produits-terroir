

<?php

session_start();

// Vérifier si un produit doit être supprimé
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_index'])) {
    $index = intval($_POST['remove_index']);
    
    if (isset($_SESSION['panier'][$index])) {
        unset($_SESSION['panier'][$index]); // Supprime le produit
        $_SESSION['panier'] = array_values($_SESSION['panier']); // Réorganise les index du tableau
    }
    
    header("Location: panier.php"); // Recharge la page après suppression
    exit();
}



$bdd = new PDO('mysql:host=localhost;dbname=terroirbd;charset=utf8', 'root', '');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id_produit"], $_POST["quantite"])) {
    $id_client = $_SESSION['user_id']; // ID du client connecté
    $id_produit = $_POST["id_produit"];
    $quantite = $_POST["quantite"];

    $query = $bdd->prepare("INSERT INTO panier (id_client, id_produit, quantite) VALUES (?, ?, ?)");
    $query->execute([$id_client, $id_produit, $quantite]);

    header("Location: panier.php");
    exit();}
    
// Vérifie si un produit a été ajouté au panier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nom']) && !empty($_POST['prix'])) {
    $produit = [
        'nom' => htmlspecialchars($_POST['nom']),
        'prix' => floatval($_POST['prix']),
        'image' => htmlspecialchars($_POST['image']),
        'quantite' => intval($_POST['quantite'])
    ];

    // Stocker dans la session du panier
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
    }
    $_SESSION['panier'][] = $produit;

    // Redirige vers la page panier après ajout
    header("Location: panier.php");
    exit();
}




// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit();
}


// Initialiser le panier si non existant
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}


// Ajouter un produit au panier
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["nom"], $_POST["prix"], $_POST["quantite"])) {
    $produit = [
        "id" => uniqid(),
        "nom" => $_POST["nom"],
        "prix" => $_POST["prix"],
        "quantite" => $_POST["quantite"]
    ];
    $_SESSION['panier'][] = $produit;
    header("Location: panier.php");
    exit();
}

// Supprimer un produit du panier
if (isset($_GET['supprimer'])) {
    foreach ($_SESSION['panier'] as $key => $produit) {

        if ($produit['id'] == $_GET['supprimer']) {
            unset($_SESSION['panier'][$key]);
        }
    }
    header("Location: panier.php");
    exit();
}

// Vider le panier
if (isset($_GET['vider'])) {
    $_SESSION['panier'] = [];
    header("Location: panier.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier</title>
    <link rel="stylesheet" href="panier.css"> <!-- Lien vers le fichier CSS -->
</head>
<body>

<header>
    <h1>🛒 Mon Panier</h1>
</header>

<div class="panier-container">
    <div class="panier-container">
    <?php if (!empty($_SESSION['panier'])) : ?>
        <table class="panier-table">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

                <?php 
$totalGeneral = 0; // Déclare et initialise la variable
foreach ($_SESSION['panier'] as $index => $produit) : 
    $total = $produit['prix'] * $produit['quantite'];
    $totalGeneral += $total; // Ajoute au total général
?>
    <tr>
        <td><?php echo htmlspecialchars($produit['nom']); ?></td>
        <td><?php echo number_format($produit['prix'], 2); ?> DZD</td>
        <td><?php echo $produit['quantite']; ?></td>
        <td><?php echo number_format($total, 2); ?> DZD</td>
        <td>
            <form method="POST" action="panier.php">
                <input type="hidden" name="remove_index" value="<?php echo intval($index); ?>">
                <button type="submit" class="btn-supprimer">❌ Supprimer</button>
            </form>
        </td>
    </tr>
<?php endforeach; ?>
            </tbody>
        </table>
        <div class="total">
            <strong>Total général :</strong> <?php echo number_format($totalGeneral, 2); ?> DZD
        </div>
    <?php else : ?>
        <p class="empty-message">Votre panier est vide. Ajoutez des produits pour continuer vos achats !</p>
        <a href="nos produits.php" class="btn-retour">🛍️ Retour à la boutique</a>
    <?php endif; ?>
</div>

               


        
<div class="total">
    <strong>Total général :</strong> <?php echo isset($totalGeneral) ? number_format($totalGeneral, 2) : "0.00"; ?> DZD
</div>


        <div class="actions">
            <a href="Nos produits.php" class="btn-retour">🛍️ Continuer vos achats</a>
            <a href="paiement.php" class="btn-paiement">💳 Passer au paiement</a>
            <a href="panier.php?vider=1" class="btn-vider">🗑️ Vider le panier</a>
        </div>

</div>

</body>
</html>
