<?php
class Categorie
{
    private $con;
    private $id;
    private $nom;
    private $description;

    public function __construct($db_con){
        $this->con = $db_con;
    }

    // Setters
    public function setid($id): void {
        $this->id = $id;
    }
    public function setNom($nom): void {
        $this->nom = $nom;
    }
    public function setDescription($description): void {
        $this->description = $description;
    }

    // Getters
    public function getid(): mixed {
        return $this->id;
    }
    public function getNom(): mixed {
        return $this->nom;
    }
    public function getDescription(): mixed {
        return $this->description;
    }

    // Enregistrer une catégorie
    public function save_categorie(): bool {
        $query = $this->con->prepare("INSERT INTO categories(nom, description) VALUES (?, ?)");
        return $query->execute([$this->nom, $this->description]);
    }

    // Lire les catégories
    public function read_categorie(): mixed {
        $query = $this->con->query("SELECT * FROM categories");
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    // Supprimer une catégorie
    public function delete_categorie($id): bool {
        $query = $this->con->prepare("DELETE FROM categories WHERE id = ?");
        return $query->execute([$id]);
    }

    // Récupérer une catégorie par son ID (à ajouter)
    public function getById($id) {
        $stmt = $this->con->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mettre à jour une catégorie
    public function update(): bool {
        $query = $this->con->prepare("UPDATE categories SET nom = ?, description = ? WHERE id = ?");
        return $query->execute([$this->nom, $this->description, $this->id]);
    }
}
?>
