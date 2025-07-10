 <!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ajouter une Catégorie</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
 <body>
    

 <aside class="w-64 bg-gray-900 text-white flex flex-col min-h-screen fixed">
    <div class="px-6 py-4 text-2xl font-bold text-orange-500">
      Admin Panel
    </div>
    <nav class="flex flex-col gap-2 px-4">
      <a href="#" class="block py-2 px-3 rounded hover:bg-gray-800">📊 Tableau de bord</a>
      <a href="addprod.php" class="block py-2 px-3 rounded hover:bg-gray-800">➕ Ajouter Produit</a>
      <a href="listcategorie.php" class="block py-2 px-3 rounded hover:bg-gray-800">📁 Catégories</a>
      <a href="listprod.php" class="block py-2 px-3 rounded hover:bg-gray-800">📦 Produits</a>
      <a href="liste_commandes.php" class="block py-2 px-3 rounded hover:bg-gray-800">🛒 Commandes</a>
      <a href="users.php" class="block py-2 px-3 rounded hover:bg-gray-800">👥 Utilisateurs</a>
      <a href="../Controllers/deconnexioncontroller.php" class="mt-auto block py-2 px-3 rounded hover:bg-red-600 text-red-300">🚪 Déconnexion</a>
    </nav>
  </aside>
   </body>