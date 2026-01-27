<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Navbar Alibaba</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    .dropdown:hover .dropdown-menu,
    .dropdown:focus-within .dropdown-menu {
      display: block;
    }
  </style>
</head>

<body class="bg-gray-100">

  <?php 
  $count = array_sum($_SESSION['panier'] ?? []);
  $isLoggedIn = isset($_SESSION['id']);
  $nom_utilisateur = $_SESSION['prenom'] ?? $_SESSION['nom'] ?? '';
  $initiale = $nom_utilisateur ? strtoupper(substr($nom_utilisateur, 0, 1)) : '';
  ?>

  <!-- Barre de navigation -->
  <header class="bg-white shadow-md fixed top-0 left-0 w-full z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-y-4">

      <!-- Logo -->
      <div class="text-2xl font-bold text-orange-500">XtraShop</div>

      <!-- Barre de recherche -->
      <div class="w-full md:flex-1 md:mx-6">
        <div class="flex">
          <input type="text" id="searchInput" placeholder="Rechercher des produits..."
            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500">
          <button class="bg-orange-500 text-white px-4 py-2 rounded-r-md hover:bg-orange-600">
            <i class="fas fa-search"></i>
          </button>
        </div>
      </div>

      <!-- Icônes -->
      <div class="flex items-center space-x-6">
        
        <!-- SECTION PROFIL (à gauche) -->
        <div class="flex items-center space-x-2">
          <?php if ($isLoggedIn && $nom_utilisateur): ?>
            <!-- Utilisateur connecté : Cercle profil avec menu déroulant -->
            <div class="dropdown relative">
              <button class="w-9 h-9 flex items-center justify-center rounded-full 
                            bg-orange-500 text-white font-bold text-sm shadow hover:bg-orange-600 
                            transition-all focus:outline-none">
                <?= $initiale ?>
              </button>
              
              <!-- Menu déroulant profil -->
              <div class="dropdown-menu hidden absolute right-0 mt-2 w-56 bg-white border rounded-md shadow-lg p-4 z-50">
                <h3 class="text-gray-700 font-semibold mb-3">Bonjour, <?= htmlspecialchars($nom_utilisateur) ?></h3>
                <ul class="space-y-2">
                  <li><a href="mes_achats.php" class="block text-gray-700 hover:text-orange-500"><i class="fas fa-box"></i> Mes commandes</a></li>
                  <li><a href="compte_bancaire.php" class="block text-gray-700 hover:text-orange-500"><i class="fas fa-credit-card"></i> Mon compte bancaire</a></li>
                  <li><a href="messages.php" class="block text-gray-700 hover:text-orange-500"><i class="fas fa-envelope"></i> Messages</a></li>
                  <li><a href="favoris.php" class="block text-gray-700 hover:text-orange-500"><i class="fas fa-heart"></i> Mes favoris</a></li>
                  <li><hr class="my-2"></li>
                  <li><a href="../Controllers/deconnexioncontroller.php" class="block text-gray-700 hover:text-orange-500"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
                </ul>
              </div>
            </div>
            
            <!-- Lien déconnexion visible -->
            <a href="../Controllers/deconnexioncontroller.php" class="text-gray-700 hover:text-orange-500 text-sm whitespace-nowrap">
              <i class="fas fa-sign-out-alt mr-1"></i> Déconnexion
            </a>
            
          <?php else: ?>
            <!-- Utilisateur non connecté : Lien connexion -->
            <a href="connexion.php" class="text-gray-700 hover:text-orange-500 text-sm whitespace-nowrap">
              <i class="fas fa-user mr-1"></i> Connexion
            </a>
          <?php endif; ?>
        </div>

        <!-- SÉPARATEUR (toujours visible) -->
        <span class="text-gray-300 text-xl">|</span>

        <!-- SECTION PANIER (toujours visible) -->
        <div class="flex items-center space-x-4">
          <!-- Favoris -->
          <a href="favoris.php" class="text-gray-700 hover:text-orange-500 text-lg">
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
    </div>

    <!-- Menu Catégories -->
    <?php
    require_once '../config/Database.php';
    $db = new Database();
    $conn = $db->connect();

    // Récupérer uniquement les catégories avec des produits en stock
    $categories = $conn->query("
      SELECT c.id, c.nom
      FROM categories c
      JOIN produits p ON c.id = p.id_categorie
      JOIN stock s ON p.id = s.produit_id
      WHERE s.quantite > 0
      GROUP BY c.id, c.nom
    ")->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <nav class="bg-orange-500 text-white mt-2">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap gap-4 justify-start">
        <?php foreach ($categories as $cat): ?>
          <a href="boutique.php?cat_id=<?= $cat['id'] ?>" class="hover:underline whitespace-nowrap">
            <?= htmlspecialchars($cat['nom']) ?>
          </a>
        <?php endforeach; ?>
      </div>
    </nav>

  </header>

  <!-- Espace pour éviter que le contenu soit caché -->
  <div class="pt-40"></div>

</body>

</html>