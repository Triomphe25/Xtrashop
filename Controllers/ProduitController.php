<?php
require_once '../../config/Database.php';
require_once '../Models/Mproduit.php';
require_once '../Models/Mimage.php';
require_once '../Models/Mstock.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = (new Database())->connect();

    // Création du produit
    $produit = new Produit($db);
    $produit->setNom($_POST['nom']);
    $produit->setDescription($_POST['description']);
    $produit->setPrixUnit($_POST['prix']);
    $produit->setIdCategorie($_POST['categorie']);

    $idProduit = $produit->save();

    if ($idProduit) {
        // Stock : on vérifie que la quantité est fournie
        if (!empty($_POST['quantite']) && intval($_POST['quantite']) > 0) {
            // Vérifier si ce produit existe déjà dans le stock
            $stmt = $db->prepare("SELECT * FROM stock WHERE produit_id = ?");
            $stmt->execute([$idProduit]);

            if ($stmt->rowCount() === 0) {
                $stock = new Stock($db);
                $stock->setProduitId($idProduit);
                $stock->setQuantite($_POST['quantite']);
                $stock->enregistrer();
            }
        }

        // Upload des images
        $target_dir = "../views/image_prod/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        if (isset($_FILES['images'])) {
            $images = $_FILES['images'];
            $imageModel = new ImageProduit($db);

            for ($i = 0; $i < count($images['name']); $i++) {
                $tmp_name = $images['tmp_name'][$i];
                $original_name = basename($images['name'][$i]);
                $safe_name = preg_replace("/[^a-zA-Z0-9\._-]/", "_", $original_name);
                $filename = uniqid() . "_" . $safe_name;
                $target_path = $target_dir . $filename;

                if (move_uploaded_file($tmp_name, $target_path)) {
                    $imageModel->setIdProduit($idProduit);
                    $imageModel->setCheminImage($filename);
                    $imageModel->save();
                }
            }
        }

        echo "<script>alert('Produit ajouté avec succès !'); window.location.href = '../Views/admin/list_produits.php';</script>";
    } else {
        echo "<script>alert('Erreur lors de l\\'enregistrement du produit.'); history.back();</script>";
    }
}
?>
