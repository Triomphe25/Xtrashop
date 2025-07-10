<?php
require_once("../Models/Mproduit.php");
require_once("../Models/Mcategorie.php");
require_once("../Models/Mimage.php");
require_once("../config/Database.php");

$db = (new Database())->connect();

// Vérifier l'ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID produit manquant'); history.back();</script>";
    exit;
}

$id = $_GET['id'];
$produitModel = new Produit($db);
$produit = $produitModel->getById($id);

if (!$produit) {
    echo "<script>alert('Produit introuvable'); history.back();</script>";
    exit;
}

$categorieModel = new Categorie($db);
$categories = $categorieModel->read_categorie();

$imageModel = new ImageProduit($db);
$images = $imageModel->getimagesbyproduit($id);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Modifier le produit</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 ">

 <?php require 'sidebar.php'; ?>>

<div class="flex">
    <!-- Contenu après la sidebar -->
    <div class="ml-64 w-full flex justify-center items-start mt-24">


        <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-xl p-8">
    <h2 class="text-2xl font-bold text-orange-500 mb-6">Modifier un Produit</h2>

    <form action="../Controllers/ProduitController.php?action=update" method="POST" enctype="multipart/form-data" class="space-y-6">
      <input type="hidden" name="id" value="<?= $produit['id'] ?>">

      <!-- Nom -->
      <div>
        <label class="block mb-1">Nom</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($produit['nom']) ?>" required
               class="w-full border rounded-lg p-2 focus:ring-orange-500 focus:border-orange-500">
      </div>

      <!-- Description -->
      <div>
        <label class="block mb-1">Description</label>
        <textarea name="description" rows="4" required
                  class="w-full border rounded-lg p-2 focus:ring-orange-500 focus:border-orange-500"><?= htmlspecialchars($produit['description']) ?></textarea>
      </div>

      <!-- Prix -->
      <div>
        <label class="block mb-1">Prix unitaire (USD)</label>
        <input type="number" step="0.01" name="prix" value="<?= $produit['prix_unitaire'] ?>" required
               class="w-full border rounded-lg p-2 focus:ring-orange-500 focus:border-orange-500">
      </div>

      <!-- Catégorie -->
      <div>
        <label class="block mb-1">Catégorie</label>
        <select name="categorie" class="w-full border rounded-lg p-2 focus:ring-orange-500 focus:border-orange-500" required>
          <option value="">-- Choisir une catégorie --</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= $produit['id_categorie'] == $cat['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($cat['nom']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Anciennes images -->
      <div>
        <label class="block mb-1">Images actuelles :</label>
        <div class="flex flex-wrap gap-3">
          <?php foreach ($images as $img): ?>
            <img src="../views/asset/image_prod/<?= $img['images'] ?>" class="w-24 h-24 object-cover border rounded">
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Nouvelles images -->
      <div>
        <label class="block mb-1">Changer les images (facultatif)</label>
        <input type="file" name="images[]" multiple accept="image/*"
               class="w-full file:bg-orange-100 file:text-orange-700 file:px-4 file:py-2 file:rounded-lg file:border-0">
      </div>

      <!-- Bouton -->
      <div class="text-right">
        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-lg">Modifier</button>
      </div>
    </form>
  </div>

    </div>
</div>
  
</body>
</html>
