<?php
// valider_commande.php
session_start();
require_once '../config/Database.php';

if (!isset($_SESSION['id']) || empty($_SESSION['panier'])) {
    header("Location: ../Views/index.php");
    exit();
}

$db = new Database();
$conn = $db->connect();

// Calculer le total
$total = 0;
foreach ($_SESSION['panier'] as $produit_id => $quantite) {
    $stmt = $conn->prepare("SELECT prix_unitaire FROM produits WHERE id = ?");
    $stmt->execute([$produit_id]);
    $produit = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($produit) {
        $total += $produit['prix_unitaire'] * $quantite;
    }
}

// Rediriger vers la page de validation avec le total
header("Location: ../Views/validation_paiement.php?total=" . $total);
exit();