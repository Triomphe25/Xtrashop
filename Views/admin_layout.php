<!-- admin_layout.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $page_title ?? 'Admin Dashboard' ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

  <!-- Sidebar -->
  <aside class="w-64 bg-gray-900 text-white flex flex-col min-h-screen fixed">
    <div class="px-6 py-4 text-2xl font-bold text-orange-500">
      Admin Panel
    </div>
    <nav class="flex flex-col gap-2 px-4">
      <a href="dashboard.php" class="block py-2 px-3 rounded hover:bg-gray-800">📊 Tableau de bord</a>
      <a href="addprod.php" class="block py-2 px-3 rounded hover:bg-gray-800">➕ Ajouter Produit</a>
      <a href="listcategorie.php" class="block py-2 px-3 rounded hover:bg-gray-800">📁 Catégories</a>
      <a href="liste_produits.php" class="block py-2 px-3 rounded hover:bg-gray-800">📦 Produits</a>
      <a href="liste_commandes.php" class="block py-2 px-3 rounded hover:bg-gray-800">🛒 Commandes</a>
      <a href="users.php" class="block py-2 px-3 rounded hover:bg-gray-800">👥 Utilisateurs</a>
      <a href="../Controllers/deconnexioncontroller.php" class="mt-auto block py-2 px-3 rounded hover:bg-red-600 text-red-300">🚪 Déconnexion</a>
    </nav>
  </aside>

  <!-- Zone principale -->
  <div class="ml-64 flex-1 p-8">
    <!-- En-tête -->
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-gray-800"><?= $page_title ?? '' ?></h1>
      <span class="text-sm text-gray-600">Bienvenue, <strong>Admin</strong></span>
    </div>
    <!-- Statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
        <h3 class="text-gray-500 text-sm uppercase mb-2">Produits</h3>
        <p class="text-2xl font-bold text-gray-900">125</p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
        <h3 class="text-gray-500 text-sm uppercase mb-2">Commandes</h3>
        <p class="text-2xl font-bold text-gray-900">84</p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
        <h3 class="text-gray-500 text-sm uppercase mb-2">Utilisateurs</h3>
        <p class="text-2xl font-bold text-gray-900">230</p>
      </div>
    </div>

    
   

    <!-- 🔻 CONTENU PERSONNALISÉ DE CHAQUE PAGE 🔻 -->
    <?php if (isset($page_content)) echo $page_content; ?>
  </div>

</body>
</html>
