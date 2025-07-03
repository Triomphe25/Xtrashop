<?php
require_once("../Models/Mcategorie.php");
require_once("../config/Database.php");

class CategorieController {

    // Ajouter une nouvelle catégorie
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

    // Lire toutes les catégories
    public function listCategories() {
        $db = (new Database())->connect();
        $categorie = new Categorie($db);
        return $categorie->read_categorie();
    }

    // Supprimer une catégorie
    public function deleteCategorie($id) {
        $db = (new Database())->connect();
        $categorie = new Categorie($db);

        try {
            if ($categorie->delete_categorie($id)) {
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
                window.location.href = '../Views/admin/categories.php';
            </script>";
        }
    }

    // Modifier une catégorie existante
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

// Gestion automatique via l'URL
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
