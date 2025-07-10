<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ajouter une Catégorie</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 ">



<?php require 'sidebar.php'; ?>>
<div class="flex">
    <!-- Contenu après la sidebar -->
    <div class="ml-64 w-full flex justify-center items-start mt-24">

    </div>
</div>




  <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8 mt-24">
    <h2 class="text-2xl font-bold text-orange-500 mb-6 text-center">Ajouter une Catégorie</h2>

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

</body>
</html>
