<?php
class Stock {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Récupérer le stock d’un produit
    public function getStockByProduitId($produit_id) {
        $query = "SELECT * FROM stock WHERE produit_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$produit_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Ajouter ou mettre à jour le stock (approvisionnement)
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

    // Enregistrer une entrée dans entrees_stock (historique)
    public function enregistrerEntreeStock($produit_id, $quantite) {
        $query = "INSERT INTO entrees_stock (produit_id, quantite, date_entree) VALUES (?, ?, NOW())";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$produit_id, $quantite]);
    }

    // Initialiser le stock avec quantité 0 (équivalent à un trigger)
    public function initialiserStock($produit_id) {
        $query = "INSERT INTO stock (produit_id, quantite) VALUES (?, 0)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$produit_id]);
    }
}
