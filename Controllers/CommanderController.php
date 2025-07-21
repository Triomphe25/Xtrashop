<?php
session_start();
require_once '../config/Database.php';

if (!isset($_SESSION['id']) || empty($_SESSION['panier'])) {
    echo "<script>alert('Votre panier est vide ou vous n’êtes pas connecté.'); window.location.href = '../Views/index.php';</script>";
    exit();
}

$user_id = $_SESSION['id'];
$date_achat = date('Y-m-d H:i:s');

$db = new Database();
$conn = $db->connect();

try {
    $conn->beginTransaction();

    // Calcul du total
    $total = 0;
    foreach ($_SESSION['panier'] as $produit_id => $quantite) {
        $stmt = $conn->prepare("SELECT prix_unitaire FROM produits WHERE id = ?");
        $stmt->execute([$produit_id]);
        $produit = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$produit) {
            throw new Exception("Produit introuvable avec l'ID : $produit_id");
        }

        $total += $produit['prix_unitaire'] * $quantite;
    }

    // 1. Insérer l'achat dans la table achats
    $insertAchat = $conn->prepare("INSERT INTO achats (id_user, date_achat, total) VALUES (?, ?, ?)");
    $insertAchat->execute([$user_id, $date_achat, $total]);
    $id_achat = $conn->lastInsertId();

    // 2. Pour chaque produit, insérer dans achats_produits et diminuer le stock
    foreach ($_SESSION['panier'] as $produit_id => $quantite) {
        // Vérifier stock disponible
        $check = $conn->prepare("SELECT s.quantite, p.nom, p.prix_unitaire FROM stock s 
                                 JOIN produits p ON s.produit_id = p.id
                                 WHERE s.produit_id = ?");
        $check->execute([$produit_id]);
        $stockData = $check->fetch(PDO::FETCH_ASSOC);

        if (!$stockData || $stockData['quantite'] < $quantite) {
            $nomProduit = $stockData['nom'] ?? "Produit inconnu";
            throw new Exception("Stock insuffisant pour le produit : \"$nomProduit\".");
        }

        // Enregistrement du produit dans achats_produits
        $insertProduit = $conn->prepare("INSERT INTO achats_produits (id_achat, id_produit, quantite, prix_unitaire) 
                                         VALUES (?, ?, ?, ?)");
        $insertProduit->execute([$id_achat, $produit_id, $quantite, $stockData['prix_unitaire']]);

        // Diminution du stock
        $updateStock = $conn->prepare("UPDATE stock SET quantite = quantite - ? WHERE produit_id = ?");
        $updateStock->execute([$quantite, $produit_id]);
    }

    // 3. Vider le panier
    unset($_SESSION['panier']);

    $conn->commit();

    echo "<script>alert('Commande enregistrée avec succès !'); window.location.href = '../Views/boutique.php';</script>";
    exit();

} catch (Exception $e) {
    $conn->rollBack();
    $message = addslashes($e->getMessage());
    echo "<script>alert('Erreur : $message'); window.location.href = '../Views/panier.php';</script>";
}
