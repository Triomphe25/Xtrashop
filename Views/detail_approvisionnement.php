<?php
session_start();

$page_title = "Détails de l’approvisionnement";

ob_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../config/Database.php';

if (!isset($_GET['id'])) {
    header("Location: liste_approvisionnements.php");
    exit();
}

$id_appro = intval($_GET['id']);

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("SELECT * FROM approvisionnements WHERE id = ?");
$stmt->execute([$id_appro]);
$appro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$appro) {
    echo "Approvisionnement introuvable.";
    exit();
}

$stmt2 = $conn->prepare("
    SELECT p.nom, ap.quantite
    FROM approvisionnements_produits ap
    JOIN produits p ON ap.id_produit = p.id
    WHERE ap.id_appro = ?
");
$stmt2->execute([$id_appro]);
$produits = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
  /* Imprimer uniquement la zone printableArea */
  @media print {
    body * {
      visibility: hidden;
    }
    #printableArea, #printableArea * {
      visibility: visible;
    }
    #printableArea {
      position: absolute;
      left: 0;
      top: 0;
      width: 100%;
      padding: 0;
      margin: 0;
    }
  }
</style>

<div class="max-w-4xl mx-auto p-6 bg-white shadow-md rounded mt-6">

    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Détails de l’approvisionnement</h1>
        <button onclick="printInvoice()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            🖨️ Imprimer la facture
        </button>
    </div>

    <div id="printableArea" class="border p-6 rounded bg-gray-50">
        <div class="mb-6">
            <p><strong class="text-gray-700">Date :</strong> <?= htmlspecialchars($appro['date_appro']) ?></p>
            <p><strong class="text-gray-700">Commentaire :</strong><br> <?= nl2br(htmlspecialchars($appro['commentaire'])) ?></p>
        </div>

        <h2 class="text-xl font-semibold mb-4 text-gray-800 border-b pb-2">Produits approvisionnés</h2>

        <table class="w-full table-auto border-collapse text-sm">
            <thead>
                <tr class="bg-gray-200 text-gray-700">
                    <th class="border p-3 text-left">Produit</th>
                    <th class="border p-3 text-right">Quantité ajoutée</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $p): ?>
                <tr class="border-b">
                    <td class="border p-3"><?= htmlspecialchars($p['nom']) ?></td>
                    <td class="border p-3 text-right"><?= intval($p['quantite']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($produits)): ?>
                <tr>
                    <td colspan="2" class="p-6 text-center text-gray-500">Aucun produit trouvé pour cet approvisionnement.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        <a href="liste_approvisionnements.php" class="text-blue-600 hover:underline">&larr; Retour à l’historique</a>
    </div>
</div>

<script>
function printInvoice() {
    window.print();
}
</script>

<?php
$page_content = ob_get_clean();
require 'admin_layout.php';
?>
