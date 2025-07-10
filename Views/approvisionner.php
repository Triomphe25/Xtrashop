<?php
require_once('../config/Database.php');
require_once('../Models/Mproduit.php');
require_once('../Models/Mstock.php');

$db = (new Database())->connect();
$produitModel = new Produit($db);
$stockModel = new Stock($db);

if (isset($_GET['id'])) {
    $produit_id = intval($_GET['id']);
    $produit = $produitModel->getProduitById($produit_id);
    $stock = $stockModel->getStockByProduitId($produit_id);
    $quantiteActuelle = $stock ? $stock['quantite'] : 0;
} else {
    echo "❌ Aucun produit sélectionné.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Approvisionner</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-bold mb-4 text-center">Approvisionnement</h2>

        <p class="mb-2"><strong>Nom du produit :</strong> <?= htmlspecialchars($produit['nom']) ?></p>
        <p class="mb-4"><strong>Quantité actuelle :</strong> <?= htmlspecialchars($quantiteActuelle) ?></p>

        <form action="../Controllers/StockController.php?action=approvisionner" method="POST">
            <input type="hidden" name="produit_id" value="<?= $produit_id ?>">

            <label for="quantite" class="block text-sm font-medium mb-1">Quantité à ajouter :</label>
            <input type="number" name="quantite" required min="1"
                   class="w-full border px-3 py-2 rounded mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400">

            <div class="text-center">
                <button type="submit" class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700">
                    ✅ Approvisionner
                </button>
            </div>
        </form>
    </div>

    <script>
        // Empêche double soumission
        document.querySelector("form").addEventListener("submit", function (e) {
            const btn = this.querySelector("button[type=submit]");
            btn.disabled = true;
            btn.innerText = "Traitement...";
        });
    </script>
</body>
</html>
