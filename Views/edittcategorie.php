<?php

$page_title = "Modifier la categorie";

ob_start();
require_once '../config/Database.php';
require_once '../Models/Mcategorie.php';

if (!isset($_GET['id'])) {
  die("Catégorie non spécifiée !");
}

$id = intval($_GET['id']);
$db = (new Database())->connect();
$categorie = new Categorie($db);
$cat = $categorie->getById($id);

if (!$cat) {
  die("Catégorie introuvable !");
}
?>




<div class="w-full max-w-lg bg-white rounded-xl shadow-lg p-8">
  <h2 class="text-2xl font-bold text-orange-500 mb-6 text-center">Modifier la Catégorie</h2>

  <form action="../Controllers/categoriecontroller.php?action=edit_categorie" method="POST" class="space-y-5">
    <input type="hidden" name="id" value="<?= htmlspecialchars($cat['id']) ?>">

    <!-- Nom -->
    <div>
      <label for="nom" class="block text-sm font-medium text-gray-700">Nom de la catégorie</label>
      <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($cat['nom']) ?>" required
        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 p-2" />
    </div>

    <!-- Description -->
    <div>
      <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
      <textarea name="description" id="description" rows="3" required
        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 p-2"
        placeholder="Brève description de la catégorie..."><?= htmlspecialchars($cat['description']) ?></textarea>
    </div>

    <!-- Bouton -->
    <div class="text-right">
      <button type="submit" name="modifier"
        class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-2 rounded-lg transition">
        Enregistrer les modifications
      </button>
    </div>
  </form>
</div>
</div>
</div>
<?php
$page_content = ob_get_clean();
require 'admin_layout.php';
?>