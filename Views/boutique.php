<?php 
if (session_status() === PHP_SESSION_NONE) {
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

<section class="product_list">
<?php
$query = isset($_GET['query']) ? htmlspecialchars($_GET['query']) : '';

if (!empty($query)) {
    // Recherche par nom
    $stmt = $conn->prepare("
        SELECT p.* 
        FROM produits p
        JOIN stock s ON p.id = s.produit_id
        WHERE s.quantite > 0 AND p.nom LIKE :query
    ");
    $stmt->execute(['query' => '%' . $query . '%']);
    echo "<h2>Résultats pour : <strong>$query</strong></h2>";
} else {
    // Affichage par défaut : tous les produits avec stock > 0
    $stmt = $conn->prepare("
        SELECT p.* 
        FROM produits p
        JOIN stock s ON p.id = s.produit_id
        WHERE s.quantite > 0
    ");
    $stmt->execute();
}

$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($produits) {
    foreach ($produits as $row) {
        $id_produit = $row['id'];

        // Récupérer la première image
        $img_stmt = $conn->prepare("SELECT images FROM photos WHERE id_prod = :id LIMIT 1");
        $img_stmt->bindParam(':id', $id_produit, PDO::PARAM_INT);
        $img_stmt->execute();
        $img_row = $img_stmt->fetch(PDO::FETCH_ASSOC);
        $image = $img_row ? $img_row['images'] : 'default.jpg';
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
<?php 
    }
} else {
    echo "<p style='color:red;'>Aucun produit trouvé.</p>";
}
?>
</section>

</body>
</html>

<script>
  const input = document.getElementById('searchInput');
  const productList = document.querySelector('.product_list');

  input.addEventListener('keyup', () => {
    const query = input.value;

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "search_ajax.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = () => {
      if (xhr.status === 200) {
        productList.innerHTML = xhr.responseText;
      }
    };

    xhr.send("query=" + encodeURIComponent(query));
  });
</script>
