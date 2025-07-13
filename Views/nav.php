<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Navbar Alibaba</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">
  <header class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex justify-between items-center">
      <!-- Logo -->
      <div class="text-2xl font-bold text-orange-500">
        Alibaba
      </div>

      <!-- Barre de recherche -->
      <div class="flex-1 mx-4 hidden md:flex">
        <input type="text" placeholder="Rechercher des produits..." 
               class="w-full px-4 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-orange-500">
        <button class="bg-orange-500 text-white px-4 py-2 rounded-r-md">
          <i class="fas fa-search"></i>
        </button>
      </div>

      <!-- Icônes -->
      <div class="flex items-center space-x-4">
        <a href="#" class="text-gray-700 hover:text-orange-500"><i class="fas fa-user"></i></a>
        <a href="#" class="text-gray-700 hover:text-orange-500"><i class="fas fa-heart"></i></a>
        <a href="#" class="text-gray-700 hover:text-orange-500"><i class="fas fa-shopping-cart"></i></a>
      </div>
    </div>

    <!-- Menu -->
    <nav class="bg-orange-500 text-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex space-x-6 overflow-x-auto">
        <a href="#" class="hover:underline">Électronique</a>
        <a href="#" class="hover:underline">Mode</a>
        <a href="#" class="hover:underline">Maison & Jardin</a>
        <a href="#" class="hover:underline">Beauté</a>
        <a href="#" class="hover:underline">Sport</a>
        <a href="#" class="hover:underline">Automobile</a>
        <a href="#" class="hover:underline">Jouets</a>
      </div>
    </nav>
  </header>

  <main class="p-4">
    <!-- Ton contenu ici -->
  </main>
</body>
</html>
