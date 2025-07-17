<?php
session_start();
$page_title = "liste des produits";

ob_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once '../config/Database.php';

$db = new Database();
$conn = $db->connect();

// Récupérer tous les produits avec stock
$stmt = $conn->prepare("
    SELECT p.id, p.nom, p.prix_unitaire, s.quantite 
    FROM produits p 
    LEFT JOIN stock s ON p.id = s.produit_id
    ORDER BY p.nom ASC
");
$stmt->execute();
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Liste des Produits</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6"> -->

    <h1 class="text-3xl mb-6">Liste des produits</h1>

    <a href="approvisionner_multiple.php" 
       class="mb-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
       Approvisionnement multiple
    </a>

    <table class="min-w-full bg-white rounded shadow">
        <thead>
            <tr class="bg-gray-200 text-left">
                <th class="p-3">Nom</th>
                <th class="p-3">Prix Unitaire (€)</th>
                <th class="p-3">Stock</th>
                <th class="p-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produits as $p): ?>
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3"><?= htmlspecialchars($p['nom']) ?></td>
                <td class="p-3"><?= number_format($p['prix_unitaire'], 2) ?></td>
                <td class="p-3"><?= intval($p['quantite']) ?></td>
                <td class="p-3 space-x-2">
                    <a href="editprod.php?id=<?= $p['id'] ?>"
                       class="text-blue-600 hover:underline">Modifier</a>

                    <a href="approvisionner_unique.php?id=<?= $p['id'] ?>"
                       class="text-green-600 hover:underline">Approvisionner</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php
$page_content = ob_get_clean();
require 'admin_layout.php';
?>

