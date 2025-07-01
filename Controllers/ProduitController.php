<?php
require_once("../Models/Mproduit.php");
require_once("../config/Database.php");

class ProduitController {

    public function createProduct() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->connect();
            $produit = new Produit($db);

            $nom = htmlspecialchars($_POST['nom']);
            $description = htmlspecialchars($_POST['description']);

            $produit->setNom($nom);
            $produit->setDescription($description);

            try {
                // Enregistrement du produit
                $stmt = $db->prepare("INSERT INTO produit(nom, descriptions) VALUES (?, ?)");
                $stmt->execute([$nom, $description]);
                $idproduit = $db->lastInsertId();

                // Vérifie s’il y a des images
                if (!empty($_FILES['images']['name'][0])) {
                    $images = $_FILES['images'];

                    foreach ($images['tmp_name'] as $index => $tmpName) {
                        $imageName = time() . '_' . basename($images['name'][$index]);
                        $targetPath = "../uploads/" . $imageName;

                        if (move_uploaded_file($tmpName, $targetPath)) {
                            $stmtImg = $db->prepare("INSERT INTO images_produits (idproduit, chemin_image) VALUES (?, ?)");
                            $stmtImg->execute([$idproduit, $imageName]);
                        }
                    }
                }

                echo "<script>
                    alert('✅ Produit ajouté avec succès.');
                    window.location.href = '../Views/addprod.php';
                </script>";
                exit();

            } catch (PDOException $e) {
                echo "<script>
                    alert('❌ Erreur : " . addslashes($e->getMessage()) . "');
                    window.location.href = '../Views/addprod.php';
                </script>";
            }
        }
    }
}

$controller = new ProduitController();
$controller->createProduct();
