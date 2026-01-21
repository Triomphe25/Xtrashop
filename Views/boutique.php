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

    <?php
    // ✅ Inclure header.php s'il existe
    if (file_exists("header.php")) {
        require_once "header.php";
    }
    ?>

    <section class="product_list">
        <?php
        $query = isset($_GET['query']) ? htmlspecialchars($_GET['query']) : '';
        $cat_id = isset($_GET['cat_id']) ? intval($_GET['cat_id']) : null;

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
        } elseif ($cat_id) {
            // Filtrage par catégorie
            $stmt = $conn->prepare("
        SELECT p.* 
        FROM produits p
        JOIN stock s ON p.id = s.produit_id
        WHERE s.quantite > 0 AND p.id_categorie = :cat_id
    ");
            $stmt->execute(['cat_id' => $cat_id]);

            // Récupérer le nom de la catégorie pour l'affichage
            $cat_stmt = $conn->prepare("SELECT nom FROM categories WHERE id = ?");
            $cat_stmt->execute([$cat_id]);
            $categorie = $cat_stmt->fetchColumn();
            echo "<h2>Catégorie : <strong>" . htmlspecialchars($categorie) . "</strong></h2>";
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

<script>
function toggleFavori(event, element) {
    event.preventDefault(); // empêche le lien de rediriger
    element.classList.toggle('active');

    // Optionnel : appel AJAX pour ajouter en favoris côté serveur
    fetch(element.href)
        .then(response => response.text())
        .then(data => {
            console.log("Favori enregistré.");
        })
        .catch(err => {
            console.error("Erreur lors de l'ajout aux favoris", err);
        });
}
</script>


</body>

</html>