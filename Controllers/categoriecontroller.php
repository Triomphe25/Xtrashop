<?php
require_once("../Models/Mcategorie.php");
require_once("../Models/Mproduit.php");
require_once("../Models/Mstock.php");
require_once("../Models/Mimage.php");
require_once("../config/Database.php");

class CategorieController {

    // Ajouter une catégorie
    public function createCategorie() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enregistrer'])) {
            $db = (new Database())->connect();
            $categorie = new Categorie($db);

            $nom = htmlspecialchars(trim($_POST['nom']));
            $description = htmlspecialchars(trim($_POST['description']));

            $categorie->setNom($nom);
            $categorie->setDescription($description);

            try {
                if ($categorie->save_categorie()) {
                    echo "<script>
                        alert('✅ Catégorie ajoutée avec succès.');
                        window.location.href = '../Views/addcategorie.php';
                    </script>";
                } else {
                    throw new Exception("Échec de l'enregistrement de la catégorie.");
                }
            } catch (Exception $e) {
                echo "<script>
                    alert('❌ Erreur : " . addslashes($e->getMessage()) . "');
                    window.location.href = '../Views/addcategorie.php';
                </script>";
            }
        }
    }

    // Lire les catégories
public function deleteCategorie($id) {
    $db = (new Database())->connect();
    $categorieModel = new Categorie($db);
    $produitModel = new Produit($db);
    $stockModel = new Stock($db);
    $photoModel = new ImageProduit($db);

    try {
        // 1. Récupérer les produits liés à cette catégorie
        $produits = $produitModel->getProduitsByCategorie($id);

        foreach ($produits as $produit) {
            $produit_id = $produit['id'];

            // 2. Supprimer les photos liées
            $photoModel->deleteByProduit($produit_id);

            // 3. Supprimer les entrées de stock (entrees_stock)
            // $stockModel->deleteEntreesStockByProduit($produit_id);

            // 4. Supprimer les sorties de stock (sorties_stock)
            // $stockModel->deleteSortiesStockByProduit($produit_id);

            // 5. Supprimer le stock courant (stock)
            // $stockModel->deleteByProduit($produit_id);

            // 6. Supprimer le produit
            $produitModel->delete($produit_id);
        }

        // 7. Supprimer la catégorie
        if ($categorieModel->delete_categorie($id)) {
            echo "<script>
                alert('✅ Catégorie supprimée avec succès.');
                window.location.href = '../Views/admin/listcategorie.php';
            </script>";
        } else {
            throw new Exception("Impossible de supprimer la catégorie.");
        }

    } catch (Exception $e) {
        echo "<script>
            alert('❌ Erreur : " . addslashes($e->getMessage()) . "');
            window.location.href = '../Views/admin/listcategorie.php';
        </script>";
    }
}




    // Modifier une catégorie
    public function editCategorie() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier'])) {
            $db = (new Database())->connect();
            $categorie = new Categorie($db);

            $id = intval($_POST['id']);
            $nom = htmlspecialchars(trim($_POST['nom']));
            $description = htmlspecialchars(trim($_POST['description']));

            $categorie->setid($id);
            $categorie->setNom($nom);
            $categorie->setDescription($description);

            try {
                if ($categorie->update()) {
                    echo "<script>
                        alert('✅ Catégorie modifiée avec succès.');
                        window.location.href = '../Views/admin/listcategorie.php';
                    </script>";
                } else {
                    throw new Exception("Échec de la mise à jour.");
                }
            } catch (Exception $e) {
                echo "<script>
                    alert('❌ Erreur : " . addslashes($e->getMessage()) . "');
                    window.location.href = '../Views/admin/editcategorie.php?id=" . $id . "';
                </script>";
            }
        }
    }
}

// Routing automatique
if (isset($_GET['action'])) {
    $controller = new CategorieController();

    if ($_GET['action'] === 'create_categorie') {
        $controller->createCategorie();
    }

    if ($_GET['action'] === 'delete' && isset($_GET['id'])) {
        $controller->deleteCategorie($_GET['id']);
    }

    if ($_GET['action'] === 'edit_categorie') {
        $controller->editCategorie();
    }
}
