<?php
require_once '../config/Database.php';
require_once '../Models/Mproduit.php';
require_once '../Models/Mimage.php';

$db = (new Database())->connect();
$produitModel = new Produit($db);
$imageModel = new ImageProduit($db); 

// Limite à 10 produits
$produits = $produitModel->getLimited(10);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Produits récents</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<section class="max-w-7xl mx-auto px-4 py-10 mt-24">
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-900">🆕 Produits disponibles</h2>
    <a href="all_products.php" class="text-sm text-indigo-600 hover:underline">See everything →</a>
  </div>

  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
    <?php foreach ($produits as $produit): ?>
      <?php
        $images = $imageModel->getImagesByProduit($produit['id']);
        $imagePath = isset($images[0]['images']) ? '../views/asset/image_prod/' . $images[0]['images'] : 'https://via.placeholder.com/150';
      ?>
      <div class="text-center bg-white border border-gray-200 rounded-lg p-4 shadow-sm hover:shadow-md transition">
        <div class="bg-gray-50 rounded-lg overflow-hidden mb-3">
          <img src="<?= htmlspecialchars($imagePath) ?>" alt="Image" class="w-full h-40 object-contain">
        </div>
        <p class="text-sm text-gray-500"><?= htmlspecialchars($produit['id_categorie']) ?></p>
        <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($produit['nom']) ?></h3>
        <p class="text-gray-800 font-medium mb-2"><?= number_format($produit['prix_unitaire'], 2) ?> $</p>

        <button class="bg-orange-500 hover:bg-orange-600 text-white text-sm px-4 py-2 rounded">
          🛒 Ajouter au panier
        </button>
      </div>
    <?php endforeach; ?>
  </div>
</section>

</body>
</html>
