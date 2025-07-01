<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Panier Amazon Style</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <!-- NAVBAR -->
  <nav class="bg-white shadow p-4 flex justify-between items-center sticky top-0 z-50">
    <h1 class="text-xl font-bold text-orange-600">AmazonClone</h1>

    <div class="relative">
      <button id="cartBtn" class="relative">
        🛒
        <span id="cartCount" class="absolute -top-2 -right-2 bg-red-600 text-white text-xs px-1.5 py-0.5 rounded-full">0</span>
      </button>

      <!-- PANIER DÉROULANT -->
      <div id="cartDropdown" class="hidden absolute right-0 mt-2 w-64 bg-white border rounded shadow-lg z-50">
        <div id="cartItems" class="p-4 space-y-2 max-h-64 overflow-y-auto text-sm">
          <p class="text-gray-500">Votre panier est vide.</p>
        </div>
        <div class="border-t p-4">
          <button class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2 rounded">Voir le panier</button>
        </div>
      </div>
    </div>
  </nav>

  <!-- SECTION PRODUITS -->
  <section class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-2 md:grid-cols-4 gap-6">
    <div class="bg-white p-4 rounded shadow">
      <img src="https://tailwindui.com/img/ecommerce-images/product-page-01-related-product-01.jpg" class="w-full h-40 object-contain mb-2">
      <h3 class="text-gray-800 font-semibold">Stylo Amazon</h3>
      <p class="text-gray-600">$10</p>
      <button onclick="addToCart('Stylo Amazon', 10)" class="mt-2 bg-orange-500 text-white py-1 px-3 rounded hover:bg-orange-600 text-sm">Ajouter au panier</button>
    </div>

    <!-- Ajoute d'autres produits ici... -->
  </section>

  <script src="cart.js"></script>
</body>
</html>
