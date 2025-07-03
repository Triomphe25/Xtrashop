<?php
require_once '../../config/Database.php';

try {
    $db = (new Database())->connect();
    $stmt = $db->query("SELECT * FROM categories");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de connexion ou de requête : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Liste des Catégories</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen p-8">

  <div class="max-w-6xl mx-auto bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
    <!-- EN-TÊTE -->
    <div class="bg-orange-500 px-6 py-5 flex justify-between items-center text-white">
      <h1 class="text-2xl font-bold">📂 Liste des Catégories</h1>
      <a href="addcategorie.php"
         class="bg-white text-orange-600 font-semibold px-4 py-2 rounded hover:bg-orange-100 transition duration-200">
        ➕ Ajouter
      </a>
    </div>

    <!-- TABLEAU -->
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-gray-200 text-gray-700 uppercase text-xs">
          <tr>
            <th class="text-left px-6 py-3 font-medium">Nom</th>
            <th class="text-left px-6 py-3 font-medium">Description</th>
            <th class="text-center px-6 py-3 font-medium">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-100">
          <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $cat): ?>
              <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4"><?= htmlspecialchars($cat['nom']) ?></td>
                <td class="px-6 py-4"><?= htmlspecialchars($cat['description']) ?></td>
                <td class="px-6 py-4 text-center space-x-2">
                  <a href="edittcategorie.php?id=<?= $cat['id'] ?>"
                     class="inline-block px-4 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                    ✏️ Modifier
                  </a>
                  <a href="../../Controllers/CategorieController.php?action=delete&id=<?= $cat['id'] ?>"
                     onclick="return confirm('Supprimer cette catégorie ?')"
                     class="inline-block px-4 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition">
                    🗑️ Supprimer
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="3" class="text-center py-6 text-gray-500">Aucune catégorie trouvée.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
