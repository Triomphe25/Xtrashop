<?php
class Produit
{
    
    private $con;

    private $idproduit;
    private $nom;
    private $description;
    private $image;

    // Constructeur
    public function __construct($db_con){
        $this->con = $db_con;
    }

    // Setters
    public function setIdproduit($idproduit): void {
        $this->idproduit = $idproduit;
    }

    public function setNom($nom): void {
        $this->nom = $nom;
    }

    public function setDescription($description): void {
        $this->description = $description;
    }

    public function setImage($image): void {
        $this->image = $image;
    }

    // Getters
    public function getIdproduit(): mixed {
        return $this->idproduit;
    }

    public function getNom(): mixed {
        return $this->nom;
    }

    public function getDescription(): mixed {
        return $this->description;
    }

    public function getImage(): mixed {
        return $this->image;
    }

    // Enregistrer un produit
    public function save_product(): mixed {
        $query = $this->con->prepare("INSERT INTO produit(nom, descriptions, images) VALUES (?, ?, ?)");
        $query->execute(array($this->nom, $this->description, $this->image));
        return $query;
    }

    // Lire les produits
    public function read_product(): mixed {
        $query = $this->con->query("SELECT * FROM produit");
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
