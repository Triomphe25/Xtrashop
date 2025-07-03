<?php
class Produit
{
    private $con;
    private $idproduit;
    private $nom;
    private $description;
    private $prix_unit;
    private $id_categorie;

    public function __construct($db_con)
    {
        $this->con = $db_con;
    }

    public function setNom($nom)
    {
        $this->nom = $nom;
    }
    public function setDescription($description)
    {
        $this->description = $description;
    }
    public function setPrixUnit($prix_unit)
    {
        $this->prix_unit = $prix_unit;
    }
    public function setIdCategorie($id_categorie)
    {
        $this->id_categorie = $id_categorie;
    }
    public function setId($id)
    {
        $this->idproduit = $id;
    }

    public function getIdProduit()
    {
        return $this->idproduit;
    }

    public function save()
    {
        $query = $this->con->prepare("INSERT INTO produits(nom, description, prix_unitaire, id_categorie) VALUES (?, ?, ?, ?)");
        if ($query->execute([$this->nom, $this->description, $this->prix_unit, $this->id_categorie])) {
            return $this->con->lastInsertId();
        }
        return false;
    }

    public function update()
    {
        $query = $this->con->prepare("UPDATE produits SET nom = ?, description = ?, prix_unitaire = ?, id_categorie = ? WHERE idproduit = ?");
        return $query->execute([$this->nom, $this->description, $this->prix_unit, $this->id_categorie, $this->idproduit]);
    }
    // Ajoute ceci dans ta classe Produit

    public function getAll() {
    $query = $this->con->query("SELECT id, nom, description, prix_unitaire, id_categorie FROM produits");
    return $query->fetchAll(PDO::FETCH_ASSOC);
}



    
}
