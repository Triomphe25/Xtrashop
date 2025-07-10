<?php
require_once("../Models/Mstock.php");
require_once("../Models/Mproduit.php");
require_once("../config/Database.php");

class StockController {
    private static $dejaExecute = false;

    public function approvisionner() {
        if (self::$dejaExecute) return;
        self::$dejaExecute = true;

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $db = (new Database())->connect();
            $stockModel = new Stock($db);

            $produit_id = intval($_POST['produit_id']);
            $quantite_ajoutee = intval($_POST['quantite']);

            try {
                $stockModel->ajouterStock($produit_id, $quantite_ajoutee);
                $stockModel->enregistrerEntreeStock($produit_id, $quantite_ajoutee);

                echo "<script>
                    alert('✅ Produit approvisionné avec succès.');
                    window.location.href = '../Views/admin/liststock.php';
                </script>";

            } catch (Exception $e) {
                echo "<script>
                    alert('❌ Erreur : " . addslashes($e->getMessage()) . "');
                    window.location.href = '../Views/admin/liststock.php';
                </script>";
            }
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'approvisionner') {
    (new StockController())->approvisionner();
}