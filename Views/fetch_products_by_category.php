<?php
require_once "../config/Database.php";
$db = new Database();
$conn = $db->connect();

$cat_id = isset($_POST['cat_id']) ? intval($_POST['cat_id']) : 0;

$stmt = $conn->prepare("
  SELECT p.* FROM produits p
  JOIN stock s ON p.id = s.produit_id
  WHERE p.categorie_id = :cat_id AND s.quantite > 0
");
$stmt->execute(['cat_id' => $cat_id]);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($produits as $row) {
  $img_stmt = $conn->prepare("SELECT images FROM photos WHERE id_prod = :id LIMIT 1");
  $img_stmt->execute(['id' => $row['id']]);
  $img = $img_stmt->fetch(PDO::FETCH_ASSOC);
  $image = $img ? $img['images'] : 'default.jpg';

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
