<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../config/Database.php';
require_once '../Models/Mproduit.php';
require_once '../Models/Mimage.php';

$db = (new Database())->connect();
$produitModel = new Produit($db);
$imageModel = new ImageProduit($db);
$produits = $produitModel->getAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des Produits</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

  <?php require 'sidebar.php'; ?>

  <div class="md:ml-64 p-4">
    <h1 class="text-2xl sm:text-3xl font-bold text-orange-600 mb-6 text-center">📦 Liste des Produits</h1>

    <?php if (!$produits || count($produits) === 0): ?>
      <p class="text-red-500 font-bold text-center">Aucun produit trouvé.</p>
    <?php else: ?>
      <div class="overflow-x-auto bg-white rounded-lg shadow-lg">
        <table class="min-w-full text-sm sm:text-base">
          <thead class="bg-orange-500 text-white">
            <tr>
              <th class="text-left px-4 py-3">Image</th>
              <th class="text-left px-4 py-3">Nom</th>
              <th class="text-left px-4 py-3 hidden md:table-cell">Description</th>
              <th class="text-left px-4 py-3">Prix</th>
              <th class="text-left px-4 py-3">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <?php foreach ($produits as $produit): ?>
              <?php
                $id = $produit['id'];
                $images = $imageModel->getImagesByProduit($id);
                $imagePath = isset($images[0]['images']) ? '../../views/asset/image_prod/' . $images[0]['images'] : 'https://via.placeholder.com/100';
              ?>
              <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">
                  <img src="<?= htmlspecialchars($imagePath) ?>" alt="Image produit" class="w-16 h-16 object-cover rounded shadow">
                </td>
                <td class="px-4 py-3 font-medium"><?= htmlspecialchars($produit['nom']) ?></td>
                <td class="px-4 py-3 hidden md:table-cell"><?= htmlspecialchars($produit['description']) ?></td>
                <td class="px-4 py-3 text-green-600 font-semibold">
                  <?= number_format($produit['prix_unitaire'], 2) ?> $
                </td>
                <td class="px-4 py-3">
                  <div class="flex flex-col sm:flex-row sm:space-x-2 space-y-2 sm:space-y-0">
                    <a href="editprod.php?id=<?= $id ?>" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-center">Modifier</a>
                    <a href="../Controllers/ProduitController.php?action=delete&id=<?= $id ?>" onclick="return confirm('Supprimer ce produit ?')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-center">Supprimer</a>
                    <a href="approvisionner.php?id=<?= $id ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-center">Approvisionner</a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

</body>
</html>
