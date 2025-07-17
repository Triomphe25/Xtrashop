<?php
session_start();

$page_title = "Approvisionnement multiple";

ob_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../config/Database.php';

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("SELECT p.id, p.nom, s.quantite FROM produits p LEFT JOIN stock s ON p.id = s.produit_id ORDER BY p.nom ASC");
$stmt->execute();
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>





    <form action="../Controllers/ControllerApprovisionnementMultiple.php" method="POST" class="bg-white p-6 rounded shadow max-w-3xl">
        <table class="min-w-full border border-gray-300 rounded">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-3">Sélection</th>
                    <th class="p-3">Produit</th>
                    <th class="p-3">Stock actuel</th>
                    <th class="p-3">Quantité à ajouter</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $p): ?>
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3 text-center">
                        <input type="checkbox" name="choix[]" value="<?= $p['id'] ?>" />
                    </td>
                    <td class="p-3"><?= htmlspecialchars($p['nom']) ?></td>
                    <td class="p-3 text-center"><?= intval($p['quantite']) ?></td>
                    <td class="p-3 text-center">
                        <input type="number" name="quantite[<?= $p['id'] ?>]" min="0" value="0"
                               class="w-20 border border-gray-300 rounded px-2 py-1 text-center" />
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <button type="submit" class="mt-4 bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
            Approvisionner la sélection
        </button>
    </form>

    <p class="mt-6">
        <a href="liste_produits.php" class="text-blue-600 hover:underline">&larr; Retour à la liste des produits</a>
    </p>

<?php
$page_content = ob_get_clean();
require 'admin_layout.php';
?>
