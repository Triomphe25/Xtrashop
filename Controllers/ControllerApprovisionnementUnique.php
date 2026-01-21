<?php
session_start();
require_once '../config/Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['produit_id'], $_POST['quantite'])) {
    header("Location: liste_produits.php");
    exit();
}

$produit_id = intval($_POST['produit_id']);
$quantite = intval($_POST['quantite']);

if ($quantite <= 0) {
    echo "<script>alert('Quantité invalide.'); window.history.back();</script>";
    exit();
}

$db = new Database();
$conn = $db->connect();

try {
    $conn->beginTransaction();

    // 1. Créer un enregistrement d'approvisionnement
    $stmt = $conn->prepare("INSERT INTO approvisionnements (id_admin, commentaire) VALUES (?, ?)");
    $id_admin = 1; // Ici tu peux récupérer l'ID admin connecté, ici fixe pour ton cas
    $commentaire = "Approvisionnement unique pour produit ID $produit_id";
    $stmt->execute([$id_admin, $commentaire]);
    $id_appro = $conn->lastInsertId();

    // 2. Ajouter le produit approvisionné
    $stmt2 = $conn->prepare("INSERT INTO approvisionnements_produits (id_appro, id_produit, quantite) VALUES (?, ?, ?)");
    $stmt2->execute([$id_appro, $produit_id, $quantite]);

    // 3. Mettre à jour le stock
    $stmt3 = $conn->prepare("UPDATE stock SET quantite = quantite + ? WHERE produit_id = ?");
    $stmt3->execute([$quantite, $produit_id]);

    $conn->commit();

    echo "<script>alert('Approvisionnement effectué avec succès !'); window.location.href = '../Views/liste_produits.php';</script>";
    exit();

} catch (Exception $e) {
    $conn->rollBack();
    $msg = addslashes($e->getMessage());
    echo "<script>alert('Erreur : $msg'); window.history.back();</script>";
}
