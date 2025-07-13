<?php
session_start();
include_once '../config/Database.php';

// Supprimer un produit
if (isset($_GET['del'])) {
    $id_del = $_GET['del'];
    unset($_SESSION['panier'][$id_del]);
}

// Connexion à la base de données avec PDO
$db = new Database();
$conn = $db->connect();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="panier">
    <a href="index.php" class="link">Boutique</a>
    <section>
        <table>
            <tr>
                <th></th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Action</th>
            </tr>

            <?php
            $total = 0;

            if (!isset($_SESSION['panier']) || empty($_SESSION['panier'])) {
                echo "<tr><td colspan='5'>Votre panier est vide</td></tr>";
            } else {
                $ids = array_keys($_SESSION['panier']);

                // Construction de la requête SQL avec PDO
                $placeholders = implode(',', array_fill(0, count($ids), '?'));
                $stmt = $conn->prepare("SELECT * FROM produits WHERE id IN ($placeholders)");
                $stmt->execute($ids);
                $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($produits as $produit):
                    $id = $produit['id'];
                    $quantite = $_SESSION['panier'][$id];
                    $prix = $produit['prix_unitaire'];
                    $total += $prix * $quantite;
            ?>
            <tr>
                <td>
                    <?php
                    // Charger la première image depuis la table photos
                    $img_stmt = $conn->prepare("SELECT images FROM photos WHERE id_prod = ? LIMIT 1");
                    $img_stmt->execute([$id]);
                    $img = $img_stmt->fetch(PDO::FETCH_ASSOC);
                    $imagePath = $img ? "asset/image_prod/" . $img['images'] : "asset/image_prod/default.jpg";
                    ?>
                    <img src="<?= $imagePath ?>" alt="" width="50">
                </td>
                <td><?= htmlspecialchars($produit['nom']) ?></td>
                <td><?= $prix ?> $</td>
                <td>
                    <input 
                        type="number" 
                        value="<?= $quantite ?>" 
                        min="1" 
                        onchange="updateQuantity(<?= $id ?>, this.value)"
                        style="width: 60px;"
                    >
                </td>
                <td><a href="panier.php?del=<?= $id ?>"><img src="delete.jpg" alt="Supprimer" width="20"></a></td>
            </tr>
            <?php endforeach; } ?>

            <tr class="total">
                <th colspan="5" id="total">Total : <?= $total ?> $</th>
            </tr>
        </table>
    </section>

    <!-- JavaScript AJAX -->
    <script>
        function updateQuantity(id, quantite) {
            fetch('update_quantity.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + id + '&quantite=' + quantite
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'ok') {
                    location.reload(); // recharge la page pour actualiser le total
                } else {
                    alert("Erreur de mise à jour");
                }
            });
        }
    </script>
</body>
</html>
