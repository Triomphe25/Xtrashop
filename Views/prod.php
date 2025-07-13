<?php
session_start();
include_once 'database.php';

// Supprimer un produit
if (isset($_GET['del'])) {
    $id_del = $_GET['del'];
    unset($_SESSION['panier'][$id_del]);
}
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
                $produits = mysqli_query($con, "SELECT * FROM produits WHERE id IN (" . implode(',', $ids) . ")");
                
                foreach ($produits as $produit):
                    $id = $produit['id'];
                    $quantite = $_SESSION['panier'][$id];
                    $prix = $produit['price'];
                    $total += $prix * $quantite;
            ?>
            <tr>
                <td><img src="img/<?= $produit['img'] ?>" alt="" width="50"></td>
                <td><?= htmlspecialchars($produit['name']) ?></td>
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
                    // Recharger juste le total (optionnel)
                    location.reload(); // recharge la page pour actualiser le total
                } else {
                    alert("Erreur de mise à jour");
                }
            });
        }
    </script>
</body>
</html>
