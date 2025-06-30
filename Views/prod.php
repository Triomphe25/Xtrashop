<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Produits Tendance</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-gray-800">

  <!-- ======= SECTION PRODUITS ======= -->
  <section class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-bold text-gray-900">Trending products</h2>
      <a href="#" class="text-sm text-indigo-600 hover:underline">See everything →</a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
      
      <!-- Produit -->
      <!-- Produit avec actions -->
<div class="text-center border border-gray-200 rounded-lg p-4 shadow-sm hover:shadow-md transition">
  <div class="bg-gray-50 rounded-lg overflow-hidden mb-3">
    <img src="https://tailwindui.com/img/ecommerce-images/category-page-04-image-card-01.jpg" alt="Stylo" class="w-full h-48 object-contain">
  </div>
  <p class="text-sm text-gray-500">Black</p>
  <h3 class="font-semibold text-gray-900">Machined Pen</h3>
  <p class="text-gray-800 font-medium mb-2">$35</p>

  <!-- Couleurs -->
  <div class="flex justify-center space-x-2 mb-4">
    <span class="h-3 w-3 rounded-full bg-black border border-gray-300"></span>
    <span class="h-3 w-3 rounded-full bg-slate-200 border border-gray-300"></span>
    <span class="h-3 w-3 rounded-full bg-yellow-300 border border-gray-300"></span>
  </div>

  <!-- Boutons actions -->
  <div class="flex flex-col gap-2">
    <button class="bg-orange-500 hover:bg-orange-600 text-white text-sm px-4 py-2 rounded">
      🛒 Ajouter au panier
    </button>

    <!-- Si admin : afficher ces boutons -->
    <div class="flex flex-col md:flex-row gap-2">
      <button class="bg-blue-500 hover:bg-blue-600 text-white text-sm w-full py-2 rounded">
        ✏️ Modifier
      </button>
      <button class="bg-green-500 hover:bg-green-600 text-white text-sm w-full py-2 rounded">
        ➕ Approvisionner
      </button>
    </div>
  </div>
</div>


      <!-- Autres produits... (même structure que ci-dessus) -->

      <div class="text-center">
        <div class="bg-gray-50 rounded-lg overflow-hidden mb-3">
          <img src="https://tailwindui.com/img/ecommerce-images/category-page-04-image-card-02.jpg" alt="Mug" class="w-full h-48 object-contain">
        </div>
        <p class="text-sm text-gray-500">Matte Black</p>
        <h3 class="font-semibold text-gray-900">Earthen Mug</h3>
        <p class="text-gray-800 font-medium">$28</p>
        <div class="flex justify-center space-x-2 mt-2">
          <span class="h-3 w-3 rounded-full bg-gray-700 border border-gray-300"></span>
          <span class="h-3 w-3 rounded-full bg-slate-200 border border-gray-300"></span>
        </div>
      </div>

      <div class="text-center">
        <div class="bg-gray-50 rounded-lg overflow-hidden mb-3">
          <img src="https://tailwindui.com/img/ecommerce-images/category-page-04-image-card-03.jpg" alt="Carnet" class="w-full h-48 object-contain">
        </div>
        <p class="text-sm text-gray-500">Natural</p>
        <h3 class="font-semibold text-gray-900">Leatherbound Daily Journal Set</h3>
        <p class="text-gray-800 font-medium">$50</p>
        <div class="flex justify-center space-x-2 mt-2">
          <span class="h-3 w-3 rounded-full bg-black border border-gray-300"></span>
          <span class="h-3 w-3 rounded-full bg-slate-200 border border-gray-300"></span>
          <span class="h-3 w-3 rounded-full bg-amber-900 border border-gray-300"></span>
        </div>
      </div>

      <div class="text-center">
        <div class="bg-gray-50 rounded-lg overflow-hidden mb-3">
          <img src="https://tailwindui.com/img/ecommerce-images/category-page-04-image-card-04.jpg" alt="Carnet noir" class="w-full h-48 object-contain">
        </div>
        <p class="text-sm text-gray-500">Black</p>
        <h3 class="font-semibold text-gray-900">Leatherbound Daily Journal</h3>
        <p class="text-gray-800 font-medium">$50</p>
        <div class="flex justify-center space-x-2 mt-2">
          <span class="h-3 w-3 rounded-full bg-black border border-gray-300"></span>
          <span class="h-3 w-3 rounded-full bg-slate-200 border border-gray-300"></span>
          <span class="h-3 w-3 rounded-full bg-yellow-200 border border-gray-300"></span>
        </div>
      </div>

    </div>
  </section>

  <!-- ======= FOOTER ======= -->
  <footer class="bg-gray-900 text-gray-200 mt-10">
    <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-2 md:grid-cols-4 gap-8">
      <div>
        <h3 class="text-sm font-semibold mb-4">À propos</h3>
        <ul class="space-y-2 text-sm">
          <li><a href="#" class="hover:underline">Notre histoire</a></li>
          <li><a href="#" class="hover:underline">Carrières</a></li>
          <li><a href="#" class="hover:underline">Partenaires</a></li>
        </ul>
      </div>

      <div>
        <h3 class="text-sm font-semibold mb-4">Aide</h3>
        <ul class="space-y-2 text-sm">
          <li><a href="#" class="hover:underline">Contact</a></li>
          <li><a href="#" class="hover:underline">FAQ</a></li>
          <li><a href="#" class="hover:underline">Livraison</a></li>
        </ul>
      </div>

      <div>
        <h3 class="text-sm font-semibold mb-4">Catégories</h3>
        <ul class="space-y-2 text-sm">
          <li><a href="#" class="hover:underline">Électronique</a></li>
          <li><a href="#" class="hover:underline">Maison</a></li>
          <li><a href="#" class="hover:underline">Accessoires</a></li>
        </ul>
      </div>

      <div>
        <h3 class="text-sm font-semibold mb-4">Newsletter</h3>
        <form>
          <input type="email" placeholder="Votre email" class="w-full p-2 mb-2 rounded text-gray-800">
          <button class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2 rounded">S’abonner</button>
        </form>
      </div>
    </div>

    <div class="border-t border-gray-700 text-center py-4 text-sm">
      &copy; 2025 Alibaba Clone. Tous droits réservés.
    </div>
  </footer>

</body>
</html>
