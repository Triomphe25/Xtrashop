<?php
class ImageProduit {
    private $con;
    private $idproduit;
    private $chemin_image;

    public function __construct($db_con) {
        $this->con = $db_con;
    }

    public function setIdProduit($idproduit) { $this->idproduit = $idproduit; }
    public function setCheminImage($chemin) { $this->chemin_image = $chemin; }

    // Enregistrer une image
    public function save(): bool {
        $query = $this->con->prepare("INSERT INTO photos(id_prod, images) VALUES (?, ?)");
        return $query->execute([$this->idproduit, $this->chemin_image]);
    }

    // Obtenir les images d’un produit
    public function getByProduit($idproduit): array {
        $query = $this->con->prepare("SELECT * FROM photos WHERE id_prod = ?");
        $query->execute([$idproduit]);
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getImagesByProduit($idProduit) {
    $stmt = $this->con->prepare("SELECT images FROM photos WHERE id_prod = ?");
    $stmt->execute([$idProduit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
?>
