<?php
require_once("../Models/Mproduit.php");
require_once("../Models/Mimage.php");
require_once("../Models/Mstock.php");
require_once("../config/Database.php");

class ProduitController {

public function createProduct() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $db = (new Database())->connect();
        $produit = new Produit($db);
        $imageModel = new ImageProduit($db);
        $stockModel = new Stock($db); // ➕ Ajout du modèle Stock

        $produit->setNom($_POST['nom']);
        $produit->setDescription($_POST['description']);
        $produit->setPrixUnit($_POST['prix']);
        $produit->setIdCategorie($_POST['categorie']);

        try {
            $idproduit = $produit->save();

            if ($idproduit) {
                // 👇 Insère dans le stock avec quantite = 0 (remplace le trigger)
                $stockModel->initialiserStock($idproduit);

                // ➕ Enregistrement des images
                if (!empty($_FILES['images']['name'][0])) {
                    $target_dir = "../Views/asset/image_prod/";
                    foreach ($_FILES['images']['tmp_name'] as $index => $tmpName) {
                        $fileName = uniqid() . '_' . basename($_FILES['images']['name'][$index]);
                        $path = $target_dir . $fileName;

                        if (move_uploaded_file($tmpName, $path)) {
                            $imageModel->setIdProduit($idproduit);
                            $imageModel->setCheminImage($fileName);
                            $imageModel->save();
                        }
                    }
                }

                echo "<script>alert('Produit ajouté avec succès.'); window.location.href = '../Views/listprod.php';</script>";
            } else {
                throw new Exception("Erreur lors de l'insertion du produit");
            }
        } catch (Exception $e) {
            echo "<script>alert('Erreur : " . addslashes($e->getMessage()) . "'); history.back();</script>";
        }
    }
}


    public function updateProduct() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->connect();
            $produit = new Produit($db);
            $imageModel = new ImageProduit($db);

            $produit->setId($_POST['id']);
            $produit->setNom($_POST['nom']);
            $produit->setDescription($_POST['description']);
            $produit->setPrixUnit($_POST['prix']);
            $produit->setIdCategorie($_POST['categorie']);

            try {
                if ($produit->update()) {
                    if (!empty($_FILES['images']['name'][0])) {
                        $imageModel->deleteImagesByProduit($_POST['id']);

                        $target_dir = "../Views/asset/image_prod/";
                        foreach ($_FILES['images']['tmp_name'] as $index => $tmpName) {
                            $fileName = uniqid() . '_' . basename($_FILES['images']['name'][$index]);
                            $path = $target_dir . $fileName;

                            if (move_uploaded_file($tmpName, $path)) {
                                $imageModel->setIdProduit($_POST['id']);
                                $imageModel->setCheminImage($fileName);
                                $imageModel->save();
                            }
                        }
                    }

                    echo "<script>alert('Produit modifié avec succès.'); window.location.href = '../Views/listprod.php';</script>";
                } else {
                    throw new Exception("Échec de la modification du produit.");
                }
            } catch (Exception $e) {
                echo "<script>alert('Erreur : " . addslashes($e->getMessage()) . "'); history.back();</script>";
            }
        }
    }

    public function deleteProduct() {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $db = (new Database())->connect();

        $produit = new Produit($db);
        $imageModel = new ImageProduit($db);
        $stockModel = new Stock($db);

        try {
            // 1. Supprimer les images du disque
            $images = $imageModel->getImagesByProduit($id);
            foreach ($images as $img) {
                $path = "../Views/asset/image_prod/" . $img['images'];
                if (file_exists($path)) {
                    unlink($path);
                }
            }

            // 2. Supprimer les lignes en base dans le bon ordre :
            $imageModel->deleteImagesByProduit($id);              // photos
            // $stockModel->deleteEntreesStockByProduit($id);        // entrees_stock
            // $stockModel->deleteSortiesStockByProduit($id);        // sorties_stock
            // $stockModel->deleteByProduit($id);                    // stock
            $produit->delete($id);                                // produit

            echo "<script>alert('✅ Produit supprimé avec succès.'); window.location.href = '../Views/listprod.php';</script>";
        } catch (Exception $e) {
            echo "<script>alert('❌ Erreur lors de la suppression : " . addslashes($e->getMessage()) . "'); history.back();</script>";
        }
    }
}

}

// Routage des actions
$action = $_GET['action'] ?? null;
$controller = new ProduitController();

if ($action === 'create') {
    $controller->createProduct();
} elseif ($action === 'update') {
    $controller->updateProduct();
} elseif ($action === 'delete') {
    $controller->deleteProduct();
}
?>
