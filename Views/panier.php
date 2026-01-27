<?php
session_start();
include_once '../config/Database.php';

$db = new Database();
$conn = $db->connect();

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
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="max-w-6xl mx-auto p-4">
        <a href="index.php" class="inline-block mb-4 px-5 py-2 bg-orange-500 text-white rounded hover:bg-orange-600">
            &larr; Retour à la boutique
        </a>

        <div class="bg-white shadow-md rounded p-6">
            <h2 class="text-2xl font-semibold mb-4 text-orange-500">Votre Panier</h2>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="p-3">Image</th>
                            <th class="p-3">Produit</th>
                            <th class="p-3">Prix</th>
                            <th class="p-3">Quantité</th>
                            <th class="p-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php
                        $total = 0;
                        if (!isset($_SESSION['panier']) || empty($_SESSION['panier'])) {
                            echo "<tr><td colspan='5' class='text-center py-6 text-gray-500'>Votre panier est vide.</td></tr>";
                        } else {
                            $ids = array_keys($_SESSION['panier']);
                            $placeholders = implode(',', array_fill(0, count($ids), '?'));
                            $stmt = $conn->prepare("SELECT * FROM produits WHERE id IN ($placeholders)");
                            $stmt->execute($ids);
                            $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

                            foreach ($produits as $produit):
                                $id = $produit['id'];
                                $quantite = $_SESSION['panier'][$id];
                                $prix = $produit['prix_unitaire'];
                                $total += $prix * $quantite;

                                // Image produit
                                $img_stmt = $conn->prepare("SELECT images FROM photos WHERE id_prod = ? LIMIT 1");
                                $img_stmt->execute([$id]);
                                $img = $img_stmt->fetch(PDO::FETCH_ASSOC);
                                $imagePath = $img ? "asset/image_prod/" . $img['images'] : "asset/image_prod/default.jpg";
                        ?>
                        <tr>
                            <td class="p-3">
                                <img src="<?= $imagePath ?>" alt="Image produit" class="h-14 w-14 object-cover rounded">
                            </td>
                            <td class="p-3 font-medium text-gray-800"><?= htmlspecialchars($produit['nom']) ?></td>
                            <td class="p-3 text-orange-500 font-semibold"><?= number_format($prix, 2) ?> €</td>
                            <td class="p-3">
                                <input 
                                    type="number" 
                                    value="<?= $quantite ?>" 
                                    min="1" 
                                    onchange="updateQuantity(<?= $id ?>, this.value)"
                                    class="w-16 border border-gray-300 rounded px-2 py-1 text-center"
                                >
                            </td>
                            <td class="p-3">
                                <a href="panier.php?del=<?= $id ?>" class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-trash-alt"></i> Supprimer
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; } ?>
                    </tbody>
                </table>
            </div>

            <?php if ($total > 0): ?>
                <div class="flex flex-col md:flex-row justify-between items-center mt-6">
                    <h3 class="text-xl font-semibold text-orange-600">Total : <?= number_format($total, 2) ?> €</h3>
                    <!-- Remplacer l'ancien bouton par celui-ci -->
                    <a href="../Controllers/valider_commande.php" 
                    class="w-full bg-orange-500 text-white py-3 px-6 rounded-lg hover:bg-orange-600 transition font-semibold text-center block">
                        <i class="fas fa-lock mr-2"></i> Valider ma commande
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Script AJAX pour mise à jour des quantités -->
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
                    location.reload();
                } else {
                    alert("Erreur de mise à jour");
                }
            });
        }
    </script>

    <!-- Font Awesome pour les icônes -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
