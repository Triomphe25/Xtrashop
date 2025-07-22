<?php
session_start();
require_once '../config/Database.php';

if (!isset($_SESSION['id'])) {
    header('Location: ../login.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Commande invalide.";
    exit;
}

$commande_id = $_GET['id'];

$db = new Database();
$conn = $db->connect();

// Sécurité : empêcher un client de voir une commande d’un autre client
$role = $_SESSION['role'];
$user_id = $_SESSION['id'];

if ($role === 'client') {
    $stmtCheck = $conn->prepare("SELECT id FROM achats WHERE id = :id AND id_user = :user_id");
    $stmtCheck->execute(['id' => $commande_id, 'user_id' => $user_id]);

    if ($stmtCheck->rowCount() === 0) {
        echo "Accès non autorisé.";
        exit;
    }
}

// Récupération des infos de la commande
$stmt = $conn->prepare("
    SELECT a.*, u.nom as nom_user
    FROM achats a
    JOIN utilisateurs u ON a.id_user = u.id
    WHERE a.id = :id
");
$stmt->execute(['id' => $commande_id]);
$commande = $stmt->fetch(PDO::FETCH_ASSOC);

// Récupération des produits de la commande
$stmt = $conn->prepare("
    SELECT ap.quantite, ap.prix_unitaire AS prix, p.nom
    FROM achats_produits ap
    JOIN produits p ON ap.id_produit = p.id
    WHERE ap.id_achat = :id
");
$stmt->execute(['id' => $commande_id]);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails de la commande</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg p-6">
        <h1 class="text-2xl font-bold mb-4 text-center">🧾 Facture de la commande #<?= htmlspecialchars($commande['id']) ?></h1>

        <div class="mb-4">
            <p><strong>Client :</strong> <?= htmlspecialchars($commande['nom_user']) ?></p>
            <p><strong>Date :</strong> <?= htmlspecialchars($commande['date_achat']) ?></p>
            <p><strong>Total :</strong> <?= number_format($commande['total'], 2) ?> $</p>
        </div>

        <h2 class="text-lg font-semibold mb-2">🛒 Produits commandés :</h2>
        <table class="w-full table-auto border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="px-4 py-2 text-left">Produit</th>
                    <th class="px-4 py-2 text-left">Quantité</th>
                    <th class="px-4 py-2 text-left">Prix unitaire</th>
                    <th class="px-4 py-2 text-left">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $prod): ?>
                    <tr class="border-t">
                        <td class="px-4 py-2"><?= htmlspecialchars($prod['nom']) ?></td>
                        <td class="px-4 py-2"><?= $prod['quantite'] ?></td>
                        <td class="px-4 py-2"><?= number_format($prod['prix'], 2) ?> $</td>
                        <td class="px-4 py-2"><?= number_format($prod['prix'] * $prod['quantite'], 2) ?> $</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="mt-6 text-center">
            <button onclick="window.print()" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                🖨️ Imprimer la facture
            </button>
        </div>
    </div>
</body>
</html>
