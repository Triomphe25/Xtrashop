<?php 
if( session_status()=== PHP_SESSION_NONE){
session_start();
}
require_once "../config/Database.php";

// Connexion PDO
$db = new Database();
$conn = $db->connect();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Afficher le nombre de produits dans le panier -->
<!-- <a href="panier.php" class="link">Panier <span><?= array_sum($_SESSION['panier'] ?? []) ?></span></a> -->

<section class="product_list">

<?php 
// Requête pour récupérer tous les produits
$stmt = $conn->prepare("SELECT * FROM produits");
$stmt->execute();
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($produits as $row) {
    $id_produit = $row['id'];

    // Récupérer la première image du produit
    $img_stmt = $conn->prepare("SELECT images FROM photos WHERE id_prod = :id LIMIT 1");
    $img_stmt->bindParam(':id', $id_produit, PDO::PARAM_INT);
    $img_stmt->execute();
    $img_row = $img_stmt->fetch(PDO::FETCH_ASSOC);
    $image = $img_row ? $img_row['images'] : 'default.jpg'; // image par défaut
?> 

    <form action="" class="product">
        <div class="image_product">
            <img src="asset/image_prod/<?php echo htmlspecialchars($image); ?>" alt="">
        </div>
        <div class="content">
            <h4 class="name"><?php echo htmlspecialchars($row['nom']); ?></h4>
            <h4 class="price"><?php echo htmlspecialchars($row['prix_unitaire']); ?> €</h4>
            <a href="ajouter_panier.php?id=<?php echo $row['id']; ?>" class="id_product">Ajouter au panier</a>
        </div>
    </form>

<?php } ?>

</section>
</body>
</html>
