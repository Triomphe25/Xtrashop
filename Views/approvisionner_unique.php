<?php
session_start();

$page_title = "liste des produits";

ob_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once '../config/Database.php';

if (!isset($_GET['id'])) {
    header("Location: liste_produits.php");
    exit();
}

$produit_id = intval($_GET['id']);

$db = new Database();
$conn = $db->connect();

// Récupérer infos produit
$stmt = $conn->prepare("SELECT p.nom, s.quantite FROM produits p LEFT JOIN stock s ON p.id = s.produit_id WHERE p.id = ?");
$stmt->execute([$produit_id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) {
    echo "Produit non trouvé.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Approvisionner <?= htmlspecialchars($produit['nom']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

    <h1 class="text-2xl mb-4">Approvisionner : <?= htmlspecialchars($produit['nom']) ?></h1>

    <form action="../Controllers/ControllerApprovisionnementUnique.php" method="POST" class="bg-white p-6 rounded shadow max-w-md">
        <input type="hidden" name="produit_id" value="<?= $produit_id ?>" />

        <p>Stock actuel : <strong><?= intval($produit['quantite']) ?></strong></p>

        <label for="quantite" class="block mt-4 mb-2 font-semibold">Quantité à ajouter</label>
        <input type="number" name="quantite" id="quantite" min="1" required
               class="w-full border border-gray-300 rounded px-3 py-2" />

        <button type="submit" class="mt-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Approvisionner
        </button>
    </form>

    <p class="mt-6">
        <a href="liste_produits.php" class="text-blue-600 hover:underline">&larr; Retour à la liste des produits</a>
    </p>

<?php
$page_content = ob_get_clean();
require 'admin_layout.php';
?>

