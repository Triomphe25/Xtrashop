<?php
session_start();

// Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Commande non spécifiée.");
}

require_once '../config/Database.php';
$db = new Database();
$conn = $db->connect();

$commande_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// 🔐 Récupérer la commande UNIQUEMENT si elle appartient à l'utilisateur
$stmt_commande = $conn->prepare("SELECT * FROM achats WHERE id = ? AND id_user = ?");
$stmt_commande->execute([$commande_id, $user_id]);
$commande = $stmt_commande->fetch(PDO::FETCH_ASSOC);

if (!$commande) {
    die("Commande introuvable ou non autorisée.");
}

// Récupérer les produits associés à la commande
$stmt_produits = $conn->prepare("
    SELECT p.nom, ap.quantite, ap.prix_unitaire, (ap.quantite * ap.prix_unitaire) AS sous_total
    FROM achats_produits ap
    JOIN produits p ON ap.id_produit = p.id
    WHERE ap.id_achat = ?
");
$stmt_produits->execute([$commande_id]);
$produits = $stmt_produits->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail Commande #<?= $commande_id ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-lg border-l-8 border-orange-500">
        <h1 class="text-2xl font-bold text-orange-600 mb-4">🛒 Détail de la commande #<?= $commande_id ?></h1>
        <p class="text-sm text-gray-500 mb-4">Date : <?= date('d/m/Y H:i', strtotime($commande['date_achat'])) ?></p>

        <table class="w-full border-collapse text-sm mb-6">
            <thead>
                <tr class="bg-orange-100 text-orange-800">
                    <th class="border p-2 text-left">Produit</th>
                    <th class="border p-2 text-right">Quantité</th>
                    <th class="border p-2 text-right">Prix unitaire (€)</th>
                    <th class="border p-2 text-right">Sous-total (€)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $prod): ?>
                <tr class="hover:bg-gray-50">
                    <td class="border p-2"><?= htmlspecialchars($prod['nom']) ?></td>
                    <td class="border p-2 text-right"><?= $prod['quantite'] ?></td>
                    <td class="border p-2 text-right"><?= number_format($prod['prix_unitaire'], 2) ?></td>
                    <td class="border p-2 text-right"><?= number_format($prod['sous_total'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p class="text-right text-lg font-semibold text-orange-700">Total : <?= number_format($commande['total'], 2) ?> €</p>

        <div class="mt-6 text-center">
            <a href="recu.php?id=<?= $commande_id ?>" target="_blank"
               class="bg-orange-500 hover:bg-orange-600 text-white py-2 px-6 rounded shadow">
               🧾 Générer le reçu
            </a>
        </div>
    </div>

</body>
</html>
