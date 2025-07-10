<?php
class ImageProduit {
    private $con;
    private $id;
    private $id_prod;
    private $chemin;

    public function __construct($db) {
        $this->con = $db;
    }

    public function setIdProduit($id) { $this->id_prod = $id; }
    public function setCheminImage($chemin) { $this->chemin = $chemin; }

    public function save(): bool {
        $stmt = $this->con->prepare("INSERT INTO photos(images, id_prod) VALUES (?, ?)");
        return $stmt->execute([$this->chemin, $this->id_prod]);
    }

    public function getImagesByProduit($id_produit): array {
        $stmt = $this->con->prepare("SELECT * FROM photos WHERE id_prod = ?");
        $stmt->execute([$id_produit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteImagesByProduit($id_produit): bool {
        $stmt = $this->con->prepare("DELETE FROM photos WHERE id_prod = ?");
        return $stmt->execute([$id_produit]);
    }
    public function deleteByProduit($produit_id) {
    $query = "DELETE FROM photos WHERE id_prod = ?";
    $stmt = $this->con->prepare($query);
    return $stmt->execute([$produit_id]);
}

}
