<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Navbar Alibaba Responsive</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">

  <!-- Header -->
  <header class="bg-gray-900 shadow-md fixed top-0 left-0 right-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
      <!-- Logo -->
      <div class="text-2xl font-bold text-white">Alibaba</div>

      <!-- Menu mobile -->
      <button id="menuBtn" class="md:hidden text-2xl text-white">
        <i class="fas fa-bars"></i>
      </button>

      <!-- Recherche -->
      <div class="flex-1 mx-4 hidden md:flex">
        <input type="text" placeholder="Rechercher des produits..." class="w-full px-4 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-slate-900">
        <button class="bg-blue-950 text-white px-4 py-2 rounded-r-md">
          <i class="fas fa-search"></i>
        </button>
      </div>

      <!-- Icônes -->
      <div class="hidden md:flex items-center space-x-4">
        <a href="#" class="text-white hover:text-gray-300"><i class="fas fa-heart"></i></a>
        <div class="relative">
          <a href="panier.html" class="text-white hover:text-gray-300 text-xl">
            <i class="fas fa-shopping-cart"></i>
          </a>
          <span id="cart-count-desktop" class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold px-1.5 py-0.5 rounded-full hidden">10</span>
        </div>

        <?php if (isset($_SESSION['id'])): ?>
          <a href="Controllers/deconnexioncontroller.php" class="text-white hover:text-red-500">
            <i class="fas fa-sign-out-alt"></i> Déconnexion
          </a>
        <?php else: ?>
          <a href="Views/connexion.php" class="text-white hover:text-gray-300">
            <i class="fas fa-user"></i> Connexion
          </a>
        <?php endif; ?>
      </div>
    </div>

    <!-- Menu Catégories -->
    <nav class="bg-gray-900 text-white">
      <div id="menuContent" class="max-w-7xl mx-auto px-4 py-2 hidden md:flex flex-wrap gap-4 items-center md:justify-start">
        <div class="flex gap-4 flex-wrap" id="categories-base">
          <a href="#" class="text-white hover:underline">Electronique</a>
          <a href="#" class="text-white hover:underline">Mode</a>
          <a href="#" class="text-white hover:underline">Maison</a>
          <a href="#" class="text-white hover:underline">Beauté</a>
          <a href="#" class="text-white hover:underline">Sport</a>
          <a href="#" class="text-white hover:underline">Automobile</a>
        </div>
        <div class="hidden gap-4 flex-wrap" id="categories-cachees">
          <a href="#" class="text-white hover:underline">Jouets</a>
          <a href="#" class="text-white hover:underline">Alimentation</a>
          <a href="#" class="text-white hover:underline">Bureau</a>
          <a href="#" class="text-white hover:underline">Animaux</a>
          <a href="#" class="text-white hover:underline">Livres</a>
        </div>
        <button id="toggleBtn" class="ml-auto text-sm text-white hover:underline focus:outline-none">Voir toutes les catégories</button>
      </div>
    </nav>
  </header>

  <!-- Script toggle -->
  <script>
    const toggleBtn = document.getElementById('toggleBtn');
    const hiddenCats = document.getElementById('categories-cachees');
    let visible = false;
    toggleBtn.addEventListener('click', () => {
      visible = !visible;
      hiddenCats.classList.toggle('hidden', !visible);
      toggleBtn.textContent = visible ? 'Réduire' : 'Voir toutes les catégories';
    });

    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    menuBtn?.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });
  </script>
</body>
</html>
