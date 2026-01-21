



<?php
  $page_title = "Ajoute des categories";

ob_start();
?>
   <form action="../Controllers/categoriecontroller.php?action=create_categorie" method="POST" class="space-y-5">



      <!-- Nom de la catégorie -->
      <div>
        <label for="nom" class="block text-sm font-medium text-gray-700">Nom de la catégorie</label>
        <input type="text" name="nom" id="nom" required
               class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 p-2" />
      </div>

      <!-- Description -->
      <div>
        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
        <textarea name="description" id="description" rows="3"
                  class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 p-2"
                  placeholder="Brève description de la catégorie..."></textarea>
      </div>

      <!-- Bouton soumettre -->
      <div class="text-right">
        <button type="submit" name="enregistrer"
                class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-2 rounded-lg transition">
          Ajouter
        </button>
      </div>
    </form>
  </div>
<!-- Fin du contenu -->
<?php
$page_content = ob_get_clean();
require 'admin_layout.php';
?>
