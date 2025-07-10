<?php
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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tous les produits</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-gray-100">

<section class="max-w-7xl mx-auto px-4 py-10 mt-24">
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-900">🛍️ Tous les Produits</h2>
    <a href="home.php" class="text-sm text-indigo-600 hover:underline">← Retour à l’accueil</a>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    <?php foreach ($produits as $produit): ?>
      <?php
        $images = $imageModel->getImagesByProduit($produit['id']);
        $imageList = count($images) > 0 ? $images : [['images' => 'https://via.placeholder.com/150']];
      ?>
      <div class="bg-white border rounded-lg shadow hover:shadow-lg p-4 transition">
        <!-- CAROUSEL -->
        <div x-data="{ current: 0 }" class="relative mb-4">
          <div class="rounded overflow-hidden bg-gray-100 h-40 flex items-center justify-center">
            <template x-for="(image, index) in <?= htmlspecialchars(json_encode($imageList)) ?>" :key="index">
              <img x-show="current === index" :src="'../views/asset/image_prod/' + image.images" class="object-contain w-full h-40 transition-all duration-300">
            </template>
          </div>
          <?php if (count($imageList) > 1): ?>
            <button @click="current = (current - 1 + <?= count($imageList) ?>) % <?= count($imageList) ?>" class="absolute left-1 top-1/2 transform -translate-y-1/2 bg-white rounded-full shadow p-1 text-gray-500 hover:text-black">&lt;</button>
            <button @click="current = (current + 1) % <?= count($imageList) ?>" class="absolute right-1 top-1/2 transform -translate-y-1/2 bg-white rounded-full shadow p-1 text-gray-500 hover:text-black">&gt;</button>
          <?php endif; ?>
        </div>

        <!-- Infos -->
        <p class="text-sm text-gray-500"><?= htmlspecialchars($produit['id_categorie']) ?></p>
        <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($produit['nom']) ?></h3>
        <p class="text-gray-800 font-medium mb-2"><?= number_format($produit['prix_unitaire'], 2) ?> $</p>

        <!-- Bouton Panier -->
        <div x-data="{ added: false }">
          <button @click="added = !added"
            :class="added ? 'bg-green-500 hover:bg-green-600' : 'bg-orange-500 hover:bg-orange-600'"
            class="text-white text-sm px-4 py-2 w-full rounded flex items-center justify-center gap-2 transition">
            <span x-text="added ? '✅ Ajouté' : '🛒 Ajouter au panier'"></span>
          </button>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

</body>
</html>
