<?php
class Stock {
    private $con;
    private $produit_id;
    private $quantite;

    public function __construct($db_con) {
        $this->con = $db_con;
    }

    public function setProduitId($produit_id) {
        $this->produit_id = $produit_id;
    }

    public function setQuantite($quantite) {
        $this->quantite = intval($quantite);
    }

    public function enregistrer() {
        $query = $this->con->prepare("INSERT INTO stock(produit_id, quantite) VALUES (?, ?)");
        return $query->execute([$this->produit_id, $this->quantite]);
    }
}
?>
