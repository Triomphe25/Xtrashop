<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "../config/Database.php";

// Connexion
$db = new Database();
$conn = $db->connect();

$query = isset($_POST['query']) ? htmlspecialchars($_POST['query']) : '';

$sql = "
    SELECT p.* FROM produits p
    JOIN stock s ON p.id = s.produit_id
    WHERE s.quantite > 0 AND p.nom LIKE :query
";

$stmt = $conn->prepare($sql);
$stmt->execute(['query' => '%' . $query . '%']);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($produits as $row) {
    // Image
    $id_produit = $row['id'];
    $img_stmt = $conn->prepare("SELECT images FROM photos WHERE id_prod = :id LIMIT 1");
    $img_stmt->execute(['id' => $id_produit]);
    $img_row = $img_stmt->fetch(PDO::FETCH_ASSOC);
    $image = $img_row ? $img_row['images'] : 'default.jpg';

    echo '
    <form class="product">
      <div class="image_product">
        <img src="asset/image_prod/' . htmlspecialchars($image) . '" alt="">
      </div>
      <div class="content">
        <h4 class="name">' . htmlspecialchars($row['nom']) . '</h4>
        <h4 class="price">' . htmlspecialchars($row['prix_unitaire']) . ' €</h4>
        <a href="ajouter_panier.php?id=' . $row['id'] . '" class="id_product">Ajouter au panier</a>
      </div>
    </form>';
}
?>
