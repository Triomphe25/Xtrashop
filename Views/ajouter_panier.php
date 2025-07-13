<?php
include_once "../config/Database.php";

// Démarrage de la session si pas encore démarrée
if (!isset($_SESSION)) {
    session_start();
}

// Création du panier si inexistant
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = array();
}

// Connexion à la base de données via PDO
$db = new Database();
$conn = $db->connect();

// Récupération de l'ID
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sécuriser l'id

    // Préparer la requête en PDO
    $stmt = $conn->prepare("SELECT * FROM produits WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    
    if ($stmt->execute()) {
        // Vérifier si le produit existe
        if ($stmt->rowCount() == 0) {
            die("Ce produit n'existe pas");
        }

        // Ajouter le produit au panier
        if (isset($_SESSION['panier'][$id])) {
            $_SESSION['panier'][$id]++;
        } else {
            $_SESSION['panier'][$id] = 1;
        }

        header("Location:index.php");
        exit;
    } else {
        // Erreur dans l'exécution de la requête
        $errorInfo = $stmt->errorInfo();
        die("Erreur SQL : " . $errorInfo[2]);
    }
}
?>
