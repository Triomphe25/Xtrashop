<?php
session_start();
require_once '../config/Database.php';

if (!isset($_SESSION['id']) || empty($_SESSION['panier'])) {
    header('Location: ../Views/index.php');
    exit();
}

$user_id = $_SESSION['id'];
$date_sortie = date('Y-m-d H:i:s');

$db = new Database();
$conn = $db->connect();

try {
    // Début de transaction
    $conn->beginTransaction();

    foreach ($_SESSION['panier'] as $produit_id => $quantite) {
        // Vérifier si le stock est suffisant
        $check = $conn->prepare("SELECT quantite FROM stock WHERE produit_id = ?");
        $check->execute([$produit_id]);
        $stockData = $check->fetch(PDO::FETCH_ASSOC);

        if (!$stockData || $stockData['quantite'] < $quantite) {
            throw new Exception("Stock insuffisant pour le produit ID $produit_id.");
        }

        // Insérer dans sorties_stock
        $insert = $conn->prepare("INSERT INTO sorties_stock (produit_id, quantite, date_sortie, id_user) VALUES (?, ?, ?, ?)");
        $insert->execute([$produit_id, $quantite, $date_sortie, $user_id]);

        // Mettre à jour le stock
        $update = $conn->prepare("UPDATE stock SET quantite = quantite - ? WHERE produit_id = ?");
        $update->execute([$quantite, $produit_id]);
    }

    // Vider le panier
    unset($_SESSION['panier']);

    // Valider la transaction
    $conn->commit();

    // Rediriger avec message de succès
    header("Location: ../Views/index.php?success=commande_effectuee");
    exit();

} catch (Exception $e) {
    // En cas d'erreur, annuler la transaction
    $conn->rollBack();
    echo "Erreur lors de la commande : " . $e->getMessage();
}
