<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "../config/Database.php"; // adapte le chemin si nécessaire

// Connexion à la base de données
$db = new Database();
$conn = $db->connect();

$produits = [];

if (isset($_GET['query'])) {
    $query = htmlspecialchars($_GET['query']);

    $stmt = $conn->prepare("SELECT * FROM produits WHERE nom LIKE :query");
    $stmt->execute(['query' => '%' . $query . '%']);
    $produits = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Résultats de la recherche</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<h1 class="text-2xl font-bold mb-4">
  Résultats pour "
  <?= isset($_GET['query']) ? htmlspecialchars($_GET['query']) : '' ?>"
</h1>

<?php if (count($produits) > 0): ?>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <?php foreach ($produits as $produit): ?>
      <div class="bg-white p-4 rounded shadow">
        <h2 class="text-xl font-semibold text-orange-500"><?= htmlspecialchars($produit['nom']) ?></h2>
        <p class="text-gray-600"><?= htmlspecialchars($produit['description']) ?></p>
        <p class="text-gray-800 font-bold">Prix : <?= $produit['prix'] ?> €</p>
      </div>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <p class="text-red-500">Aucun produit trouvé.</p>
<?php endif; ?>

</body>
</html>
