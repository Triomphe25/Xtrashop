<?php
session_start();
require_once '../config/Database.php';

$db = new Database();
$conn = $db->connect();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['choix']) || !isset($_POST['quantite'])) {
    echo "<script>alert('Aucun produit sélectionné.'); window.history.back();</script>";
    exit();
}

$id_admin = 1; // Ton ID admin fixe (ou session)

try {
    $conn->beginTransaction();

    // 1. Créer l'approvisionnement
    $commentaire = "Approvisionnement multiple";
    $stmt = $conn->prepare("INSERT INTO approvisionnements (id_admin, commentaire) VALUES (?, ?)");
    $stmt->execute([$id_admin, $commentaire]);
    $id_appro = $conn->lastInsertId();

    // 2. Parcourir chaque produit sélectionné
    foreach ($_POST['choix'] as $produit_id) {
        $qte = intval($_POST['quantite'][$produit_id] ?? 0);

        if ($qte > 0) {
            // Insérer produit approvisionné
            $stmt2 = $conn->prepare("INSERT INTO approvisionnements_produits (id_appro, id_produit, quantite) VALUES (?, ?, ?)");
            $stmt2->execute([$id_appro, $produit_id, $qte]);

            // Mettre à jour stock
            $stmt3 = $conn->prepare("UPDATE stock SET quantite = quantite + ? WHERE produit_id = ?");
            $stmt3->execute([$qte, $produit_id]);
        }
    }

    $conn->commit();

    echo "<script>alert('Approvisionnement effectué avec succès !'); window.location.href = '..Views/liste_produits.php';</script>";
    exit();

} catch (Exception $e) {
    $conn->rollBack();
    $msg = addslashes($e->getMessage());
    echo "<script>alert('Erreur : $msg'); window.history.back();</script>";
}
