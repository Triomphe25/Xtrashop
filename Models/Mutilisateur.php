<?php
// Models/Mutilisateur.php (mis à jour)
class User {
    private $conn;
    private $table = "utilisateurs";

    private $id;
    private $nom;
    private $email;
    private $mdp;
    private $role;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Getters (ajoutés)
    public function getId() {
        return $this->id;
    }

    public function getNom() {
        return $this->nom;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getRole() {
        return $this->role;
    }

    // Setters
    public function setNom($nom) {
        $this->nom = $nom;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function setMdp($mdp) {
        $this->mdp = sha1($mdp);
    }

    public function setRole($role) {
        $this->role = $role;
    }

    public function setId($id) {
        $this->id = $id;
    }

    // Vérifie si l'email existe
    public function read_users_by_email($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        return $stmt;
    }

    // Enregistre un nouvel utilisateur et retourne l'ID
    public function register_user() {
        $query = "INSERT INTO " . $this->table . " (nom, email, mot_de_passe, role) 
                  VALUES (:nom, :email, :mdp, :role)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nom", $this->nom);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":mdp", $this->mdp);
        $stmt->bindParam(":role", $this->role);
        
        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return $this->id;
        }
        return false;
    }

    // Connexion utilisateur
    public function login_user($email, $password) {
        $hashed_password = sha1($password);
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email AND mot_de_passe = :password";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $hashed_password);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $user['id'];
            $this->nom = $user['nom'];
            $this->email = $user['email'];
            $this->role = $user['role'];
            return true;
        }
        return false;
    }

    // Récupère un utilisateur par ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $user['id'];
            $this->nom = $user['nom'];
            $this->email = $user['email'];
            $this->role = $user['role'];
            return $user;
        }
        return null;
    }
}
?>