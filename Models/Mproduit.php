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

    public function getById($id): ?array
    {
        $stmt = $this->con->prepare("SELECT * FROM produits WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update(): bool
    {
        $stmt = $this->con->prepare("UPDATE produits SET nom=?, description=?, prix_unitaire=?, id_categorie=? WHERE id=?");
        return $stmt->execute([$this->nom, $this->description, $this->prix_unit, $this->id_categorie, $this->idproduit]);
    }

    public function getAll()
    {
        $query = $this->con->query("SELECT id, nom, description, prix_unitaire, id_categorie FROM produits");
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($id): bool
    {
        $stmt = $this->con->prepare("DELETE FROM produits WHERE id = ?");
        return $stmt->execute([$id]);
    }
    public function getProduitsByCategorie($categorie_id)
    {
        $query = "SELECT * FROM produits WHERE id_categorie = ?";
        $stmt = $this->con->prepare($query);
        $stmt->execute([$categorie_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getProduitById($id)
    {
        $query = $this->con->prepare("SELECT * FROM produits WHERE id = ?");
        $query->execute([$id]);
        return $query->fetch(PDO::FETCH_ASSOC);
    }
    public function getLimited($limit = 10) {
    $sql = "SELECT * FROM produits ORDER BY id DESC LIMIT ?";
    $stmt = $this->con->prepare($sql);
    $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
