<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Navbar Alibaba</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">

<?php $count = array_sum($_SESSION['panier'] ?? []); ?>

<header class="bg-white shadow-md">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex justify-between items-center">
    
    <!-- Logo -->
    <div class="text-2xl font-bold text-orange-500">Alibaba</div>

    <!-- Barre de recherche (desktop uniquement) -->
    <div class="flex-1 mx-4 hidden md:flex">
      <input type="text" placeholder="Rechercher des produits..." 
             class="w-full px-4 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-orange-500">
      <button class="bg-orange-500 text-white px-4 py-2 rounded-r-md hover:bg-orange-600">
        <i class="fas fa-search"></i>
      </button>
    </div>

    <!-- Icônes compte, favoris, panier -->
    <div class="flex items-center space-x-4">
      <!-- Connexion/Déconnexion -->
      <?php if (isset($_SESSION['id'])): ?>
        <a href="Controllers/deconnexioncontroller.php" class="text-gray-700 hover:text-orange-500">
          <i class="fas fa-sign-out-alt"></i>
        </a>
      <?php else: ?>
        <a href="connexion.php" class="text-gray-700 hover:text-orange-500">
          <i class="fas fa-user"></i>
        </a>
      <?php endif; ?>

      <!-- Favoris -->
      <a href="#" class="text-gray-700 hover:text-orange-500">
        <i class="fas fa-heart"></i>
      </a>

      <!-- Panier -->
      <div class="relative">
        <a href="panier.php" class="text-gray-700 hover:text-orange-500 text-xl">
          <i class="fas fa-shopping-cart"></i>
        </a>
        <?php if ($count > 0): ?>
          <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">
            <?= $count ?>
          </span>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Menu Catégories -->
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

<!-- Espace pour éviter que le contenu soit caché par la navbar fixe -->
<div class="pt-24"></div>
