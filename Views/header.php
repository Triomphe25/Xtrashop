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

  <!-- Header fixé en haut -->
  <header class="bg-white shadow-md fixed top-0 left-0 right-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
      <!-- Logo -->
      <div class="text-2xl font-bold text-orange-500">Alibaba</div>

      <!-- Bouton menu mobile -->
      <button id="menuBtn" class="md:hidden text-2xl text-gray-600">
        <i class="fas fa-bars"></i>
      </button>

      <!-- Barre de recherche (Desktop uniquement) -->
      <div class="flex-1 mx-4 hidden md:flex">
        <input type="text" placeholder="Rechercher des produits..."
          class="w-full px-4 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-orange-500">
        <button class="bg-orange-500 text-white px-4 py-2 rounded-r-md">
          <i class="fas fa-search"></i>
        </button>
      </div>

      <!-- Icônes -->
      <div class="hidden md:flex items-center space-x-4">
        <a href="#" class="text-gray-700 hover:text-orange-500"><i class="fas fa-heart"></i></a>
        <!-- Icône Panier avec Badge (desktop) -->
        <div class="relative">
          <a href="panier.html" class="text-gray-700 hover:text-orange-500 text-xl">
            <i class="fas fa-shopping-cart"></i>
          </a>
          <span id="cart-count-desktop" class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold px-1.5 py-0.5 rounded-full hidden">10</span>
        </div>

        <a href="connexion.php" class="text-gray-700 hover:text-orange-500"><i class="fas fa-user"></i></a>
        <a href="connexion.php" class="text-gray-700 hover:text-orange-500">connexion</i></a>

      </div>
    </div>

    <!-- Menu complet (responsive) -->
    <nav class="bg-orange-500 text-white">
      <div id="menuContent" class="max-w-7xl mx-auto px-4 py-2 hidden md:flex flex-wrap gap-4 items-center md:justify-start">
        <!-- Catégories visibles -->
        <div class="flex gap-4 flex-wrap" id="categories-base">
          <a href="#" class="hover:underline">Électronique</a>
          <a href="#" class="hover:underline">Mode</a>
          <a href="#" class="hover:underline">Maison</a>
          <a href="#" class="hover:underline">Beauté</a>
          <a href="#" class="hover:underline">Sport</a>
          <a href="#" class="hover:underline">Automobile</a>
        </div>

        <!-- Catégories cachées -->
        <div class="hidden gap-4 flex-wrap" id="categories-cachees">
          <a href="#" class="hover:underline">Jouets</a>
          <a href="#" class="hover:underline">Alimentation</a>
          <a href="#" class="hover:underline">Bureau</a>
          <a href="#" class="hover:underline">Animaux</a>
          <a href="#" class="hover:underline">Livres</a>
        </div>

        <!-- Bouton Voir Plus -->
        <button id="toggleBtn" class="ml-auto text-sm hover:underline focus:outline-none">
          Voir toutes les catégories
        </button>
      </div>
    </nav>
  </header>

  <!-- Menu mobile -->
  <div id="mobileMenu" class="md:hidden hidden bg-white shadow px-4 py-2 space-y-3 mt-[120px]">
    <input type="text" placeholder="Rechercher..."
      class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500">

    <div class="flex gap-3 text-orange-600 text-lg">
      <a href="#"><i class="fas fa-heart"></i></a>
      <a href="#"><i class="fas fa-shopping-cart"></i></a>
      <a href="./auth/connexion.php"><i class="fas fa-user"></i></a>
    </div>

    <div id="mobileCategories" class="flex flex-wrap gap-3 text-sm text-orange-500">
      <span>Électronique</span>
      <span>Mode</span>
      <span>Maison</span>
      <span>Beauté</span>
      <span>Sport</span>
      <span>Automobile</span>
      <span class="hidden">Jouets</span>
      <span class="hidden">Alimentation</span>
      <span class="hidden">Bureau</span>
      <span class="hidden">Animaux</span>
      <span class="hidden">Livres</span>
    </div>

    <button id="toggleMobileCats" class="text-sm text-orange-500 underline">
      Voir toutes les catégories
    </button>
  </div>

  <!-- Contenu principal avec marge pour éviter que le contenu passe sous le header -->
  <!-- <main class="mt-32 p-4">
     Ton contenu ici 
    <p class="text-gray-700">Bienvenue sur notre boutique ! Faites défiler pour voir si la navbar reste bien fixée en haut.</p>
    <div class="h-[2000px]"></div> Pour tester le scroll
  </main> -->

  <script>
    // Toggle catégories desktop
    const toggleBtn = document.getElementById('toggleBtn');
    const hiddenCats = document.getElementById('categories-cachees');
    let visible = false;

    toggleBtn.addEventListener('click', () => {
      visible = !visible;
      hiddenCats.classList.toggle('hidden', !visible);
      toggleBtn.textContent = visible ? 'Réduire' : 'Voir toutes les catégories';
    });

    // Toggle menu mobile
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    menuBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });

    // Toggle catégories mobile
    const toggleMobileCats = document.getElementById('toggleMobileCats');
    const mobileCats = document.querySelectorAll('#mobileCategories span.hidden');
    let mobileVisible = false;

    toggleMobileCats.addEventListener('click', () => {
      mobileVisible = !mobileVisible;
      mobileCats.forEach(cat => cat.classList.toggle('hidden', !mobileVisible));
      toggleMobileCats.textContent = mobileVisible ? 'Réduire' : 'Voir toutes les catégories';
    });
  </script>

</body>

</html>