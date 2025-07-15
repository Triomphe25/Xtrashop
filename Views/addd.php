<?php
$page_title = "Ajouter un produit";

ob_start();
?>
<!-- Début du contenu spécifique à cette page -->
<div class="bg-white p-6 rounded-xl shadow-md">
  <form action="controllers/AddProductController.php" method="POST" enctype="multipart/form-data" class="space-y-4">
    <div>
      <label class="block text-gray-700">Nom du produit</label>
      <input type="text" name="nom" required class="w-full p-2 border rounded">
    </div>
    <div>
      <label class="block text-gray-700">Prix unitaire</label>
      <input type="number" name="prix" step="0.01" required class="w-full p-2 border rounded">
    </div>
    <div>
      <label class="block text-gray-700">Quantité</label>
      <input type="number" name="quantite" required class="w-full p-2 border rounded">
    </div>
    <div>
      <label class="block text-gray-700">Photo</label>
      <input type="file" name="photo[]" multiple required class="w-full p-2 border rounded">
    </div>
    <button type="submit" class="bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600">
      Enregistrer
    </button>
  </form>
</div>
<!-- Fin du contenu -->
<?php
$page_content = ob_get_clean();
require 'admin_layout.php';
?>
