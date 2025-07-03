<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

  <!-- Sidebar -->
  <aside class="w-64 bg-gray-900 text-white flex flex-col min-h-screen fixed">
    <div class="px-6 py-4 text-2xl font-bold text-orange-500">
      Admin Panel
    </div>
    <nav class="flex flex-col gap-2 px-4">
      <a href="#" class="block py-2 px-3 rounded hover:bg-gray-800">📊 Tableau de bord</a>
      <a href="addprod.php" class="block py-2 px-3 rounded hover:bg-gray-800">➕ Ajouter Produit</a>
      <a href="listcategorie.php" class="block py-2 px-3 rounded hover:bg-gray-800">📁 Catégories</a>
      <a href="liste_produits.php" class="block py-2 px-3 rounded hover:bg-gray-800">📦 Produits</a>
      <a href="liste_commandes.php" class="block py-2 px-3 rounded hover:bg-gray-800">🛒 Commandes</a>
      <a href="users.php" class="block py-2 px-3 rounded hover:bg-gray-800">👥 Utilisateurs</a>
      <a href="logout.php" class="mt-auto block py-2 px-3 rounded hover:bg-red-600 text-red-300">🚪 Déconnexion</a>
    </nav>
  </aside>

  <!-- Contenu principal -->
  <div class="ml-64 flex-1 p-8">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-gray-800">Tableau de bord</h1>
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

    <!-- Section récente -->
    <div class="bg-white p-6 rounded-xl shadow">
      <h2 class="text-xl font-semibold text-gray-800 mb-4">Dernières commandes</h2>
      <table class="min-w-full text-sm">
        <thead class="text-gray-600 border-b">
          <tr>
            <th class="text-left py-2">#</th>
            <th class="text-left py-2">Client</th>
            <th class="text-left py-2">Montant</th>
            <th class="text-left py-2">Date</th>
            <th class="text-left py-2">Statut</th>
          </tr>
        </thead>
        <tbody class="text-gray-700">
          <tr class="border-b hover:bg-gray-50">
            <td class="py-2">0012</td>
            <td class="py-2">Jean Mbala</td>
            <td class="py-2">$98.00</td>
            <td class="py-2">2025-07-02</td>
            <td class="py-2 text-green-600 font-semibold">✔ Livré</td>
          </tr>
          <tr class="border-b hover:bg-gray-50">
            <td class="py-2">0013</td>
            <td class="py-2">Sarah Lemba</td>
            <td class="py-2">$45.50</td>
            <td class="py-2">2025-07-02</td>
            <td class="py-2 text-yellow-600 font-semibold">⏳ En attente</td>
          </tr>
          <tr class="hover:bg-gray-50">
            <td class="py-2">0014</td>
            <td class="py-2">Kevin Muanda</td>
            <td class="py-2">$120.00</td>
            <td class="py-2">2025-07-01</td>
            <td class="py-2 text-red-600 font-semibold">❌ Annulée</td>
          </tr>
        </tbody>
      </table>
    </div>

  </div>
</body>
</html>
