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

// Récupérer l'approvisionnement
$stmt = $conn->prepare("SELECT * FROM approvisionnements WHERE id = ?");
$stmt->execute([$id_appro]);
$appro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$appro) {
    echo "Approvisionnement introuvable.";
    exit();
}

// Récupérer les produits liés
$stmt2 = $conn->prepare("
    SELECT p.nom, ap.quantite
    FROM approvisionnements_produits ap
    JOIN produits p ON ap.id_produit = p.id
    WHERE ap.id_appro = ?
");
$stmt2->execute([$id_appro]);
$produits = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>


    <p><strong>Date :</strong> <?= htmlspecialchars($appro['date_appro']) ?></p>
    <p><strong>Commentaire :</strong> <?= nl2br(htmlspecialchars($appro['commentaire'])) ?></p>

    <h2 class="mt-6 text-2xl mb-4">Produits approvisionnés</h2>

    <table class="min-w-full bg-white rounded shadow">
        <thead>
            <tr class="bg-gray-200 text-left">
                <th class="p-3">Produit</th>
                <th class="p-3">Quantité ajoutée</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produits as $p): ?>
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3"><?= htmlspecialchars($p['nom']) ?></td>
                <td class="p-3"><?= intval($p['quantite']) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($produits)): ?>
            <tr>
                <td colspan="2" class="text-center p-6 text-gray-500">Aucun produit trouvé pour cet approvisionnement.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <p class="mt-6">
        <a href="liste_approvisionnements.php" class="text-blue-600 hover:underline">&larr; Retour à l’historique</a>
    </p>

<?php
$page_content = ob_get_clean();
require 'admin_layout.php';
?>
