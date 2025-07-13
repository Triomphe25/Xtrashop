<?php
session_start();

if (isset($_POST['id']) && isset($_POST['quantite'])) {
    $id = intval($_POST['id']);
    $quantite = intval($_POST['quantite']);

    if ($quantite > 0) {
        $_SESSION['panier'][$id] = $quantite;
    } else {
        unset($_SESSION['panier'][$id]);
    }

    echo json_encode(['status' => 'ok']);
} else {
    echo json_encode(['status' => 'error']);
}
