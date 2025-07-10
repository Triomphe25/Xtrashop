<?php
// Récupération des catégories depuis la base
require_once '../config/Database.php';

$db = (new Database())->connect();
$stmt = $db->query("SELECT id, nom FROM categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ajouter un Produit</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

  <!-- NAVBAR -->
  <nav class="fixed top-0 w-full bg-gray-900 text-white shadow z-50">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-3">
      <div class="text-xl font-bold text-orange-500">AmazonClone</div>
      <a href="panier.php" class="relative flex items-center space-x-2 px-3 py-2 hover:bg-gray-800 rounded">
        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round"
                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 8h14l-2-8M10 21a1 1 0 102 0"></path>
        </svg>
        <span id="cart-count" class="absolute top-0 left-5 bg-orange-500 text-xs font-bold px-1.5 rounded-full">1</span>
        <span class="text-sm font-semibold">Panier</span>
      </a>
    </div>
  </nav>

  <!-- FORMULAIRE -->
  <div class="pt-32 px-4 flex justify-center">
    <div class="w-full max-w-2xl bg-white border border-gray-200 shadow-xl rounded-xl p-8">
      <h2 class="text-2xl font-bold text-orange-500 mb-6">Ajouter un Produit</h2>

      <form action="../Controllers/ProduitController.php?action=create" method="POST" enctype="multipart/form-data" class="space-y-6">

        <!-- Nom -->
        <div>
          <label for="nom" class="block text-sm font-medium text-gray-700">Nom du produit</label>
          <input type="text" name="nom" id="nom" required
                 class="mt-1 block w-full rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-orange-500 p-2" />
        </div>

        <!-- Description -->
        <div>
          <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
          <textarea name="description" id="description" rows="4" required
                    class="mt-1 block w-full rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-orange-500 p-2"></textarea>
        </div>

        <!-- Prix -->
        <div>
          <label for="prix" class="block text-sm font-medium text-gray-700">Prix (USD)</label>
          <input type="number" name="prix" id="prix" step="0.01" required
                 class="mt-1 block w-full rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-orange-500 p-2" />
        </div>

        <!-- Quantité (si tu veux la stocker dans une autre table, il faut l'ignorer ici côté controller) -->
        <!-- <div>
          <label for="quantite" class="block text-sm font-medium text-gray-700">Quantité</label>
          <input type="number" name="quantite" id="quantite" min="" 
                 class="mt-1 block w-full rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-orange-500 p-2" />
        </div> -->

        <!-- Catégorie -->
        <div>
          <label for="categorie" class="block text-sm font-medium text-gray-700">Catégorie</label>
          <select name="categorie" id="categorie" required
                  class="mt-1 block w-full rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-orange-500 p-2">
            <option value="">-- Sélectionner une catégorie --</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Images -->
        <div>
          <label for="images" class="block text-sm font-medium text-gray-700">Images du produit (plusieurs possibles)</label>
          <input type="file" name="images[]" id="images" multiple accept="image/*"
                 class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4
                        file:rounded-lg file:border-0 file:text-sm file:font-semibold
                        file:bg-orange-100 file:text-orange-700 hover:file:bg-orange-200"/>
          <div id="preview" class="mt-4 flex flex-wrap gap-4"></div>
        </div>

        <!-- Bouton -->
        <div class="text-right">
          <button type="submit"
                  class="bg-orange-500 text-white px-6 py-2 rounded-lg shadow hover:bg-orange-600 transition">
            Ajouter le produit
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- APERCU IMAGES -->
  <script>
    const input = document.getElementById('images');
    const preview = document.getElementById('preview');

    input.addEventListener('change', () => {
      preview.innerHTML = '';
      Array.from(input.files).forEach(file => {
        const reader = new FileReader();
        reader.onload = (e) => {
          const img = document.createElement('img');
          img.src = e.target.result;
          img.className = "w-24 h-24 object-cover rounded border";
          preview.appendChild(img);
        };
        reader.readAsDataURL(file);
      });
    });
  </script>

</body>
</html>
