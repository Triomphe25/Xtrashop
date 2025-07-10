<?php
class Stock {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getStockByProduitId($produit_id) {
        $query = "SELECT * FROM stock WHERE produit_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$produit_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function ajouterStock($produit_id, $quantite) {
        $query = "SELECT quantite FROM stock WHERE produit_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$produit_id]);

        if ($stmt->rowCount() > 0) {
            $query = "UPDATE stock SET quantite = quantite + ? WHERE produit_id = ?";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$quantite, $produit_id]);
        } else {
            $query = "INSERT INTO stock (produit_id, quantite) VALUES (?, ?)";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$produit_id, $quantite]);
        }
    }

    public function enregistrerEntreeStock($produit_id, $quantite) {
        $query = "INSERT INTO entrees_stock (produit_id, quantite, date_entree) VALUES (?, ?, NOW())";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$produit_id, $quantite]);
    }
}