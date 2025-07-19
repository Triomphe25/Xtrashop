<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../config/Database.php';

$db = new Database();
$conn = $db->connect();

// Comptages dynamiques depuis la base de données
$count_produits = $conn->query("SELECT COUNT(*) FROM produits")->fetchColumn();
$count_commandes = $conn->query("SELECT COUNT(*) FROM achats")->fetchColumn();
$count_utilisateurs = $conn->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $page_title ?? 'Admin Dashboard' ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Barre supérieure mobile -->
<header class="bg-gray-900 text-white p-4 flex justify-between items-center md:hidden">
  <span class="text-orange-500 font-bold text-xl">Admin</span>
  <button id="toggleSidebar" class="text-white focus:outline-none">
    ☰
  </button>
</header>

<!-- Sidebar -->
<aside id="sidebar" class="w-64 bg-gray-900 text-white flex flex-col fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-50">
  <div class="px-6 py-4 text-2xl font-bold text-orange-500">Admin Panel</div>
  <nav class="flex flex-col gap-2 px-4">
    <a href="dashboard.php" class="block py-2 px-3 rounded hover:bg-gray-800">📊 Tableau de bord</a>
    <a href="addprod.php" class="block py-2 px-3 rounded hover:bg-gray-800">➕ Ajouter Produit</a>
    <a href="listcategorie.php" class="block py-2 px-3 rounded hover:bg-gray-800">📁 Catégories</a>
    <a href="liste_produits.php" class="block py-2 px-3 rounded hover:bg-gray-800">📦 Produits <span class="text-sm bg-gray-700 px-2 py-0.5 rounded ml-1"><?= $count_produits ?></span></a>
    <a href="liste_approvisionnements.php" class="block py-2 px-3 rounded hover:bg-gray-800">📦 Approvisionnement <span class="text-sm bg-gray-700 px-2 py-0.5 rounded ml-1"><?= $count_produits ?></span></a>
    <a href="liste_commandes.php" class="block py-2 px-3 rounded hover:bg-gray-800">🛒 Commandes <span class="text-sm bg-gray-700 px-2 py-0.5 rounded ml-1"><?= $count_commandes ?></span></a>
    <a href="users.php" class="block py-2 px-3 rounded hover:bg-gray-800">👥 Utilisateurs <span class="text-sm bg-gray-700 px-2 py-0.5 rounded ml-1"><?= $count_utilisateurs ?></span></a>
    <a href="../Controllers/deconnexioncontroller.php" class="mt-auto block py-2 px-3 rounded hover:bg-red-600 text-red-300">🚪 Déconnexion</a>
  </nav>
</aside>

<!-- Contenu principal -->
<div class="md:ml-64 p-4">
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800"><?= $page_title ?? '' ?></h1>
    <span class="text-sm text-gray-600">Bienvenue, <strong>Admin</strong></span>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
      <h3 class="text-gray-500 text-sm uppercase mb-2">Produits</h3>
      <p class="text-2xl font-bold text-gray-900"><?= $count_produits ?></p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
      <h3 class="text-gray-500 text-sm uppercase mb-2">Commandes</h3>
      <p class="text-2xl font-bold text-gray-900"><?= $count_commandes ?></p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
      <h3 class="text-gray-500 text-sm uppercase mb-2">Utilisateurs</h3>
      <p class="text-2xl font-bold text-gray-900"><?= $count_utilisateurs ?></p>
    </div>
  </div>

  <!-- Contenu spécifique de la page -->
  <?php if (isset($page_content)) echo $page_content; ?>
</div>

<!-- Script menu responsive -->
<script>
  const toggleBtn = document.getElementById('toggleSidebar');
  const sidebar = document.getElementById('sidebar');
  toggleBtn?.addEventListener('click', () => {
    sidebar.classList.toggle('-translate-x-full');
  });
</script>

</body>
</html>
