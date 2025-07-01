<?php
class User {
    private $conn;
    private $table = "utilisateurs";

    private $nom;
    private $email;
    private $mdp;

    public function __construct($db) {
        $this->conn = $db;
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

    // Vérifie si l'email existe
    public function read_users_by_email($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        return $stmt;
    }

    // Enregistre un nouvel utilisateur
    public function register_user() {
        $query = "INSERT INTO " . $this->table . " (nom, email, mot_de_passe) VALUES (:nom, :email, :mdp)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nom", $this->nom);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":mdp", $this->mdp);
        return $stmt->execute();
    }

    // Connexion utilisateur
    public function login_user($email, $password) {
        $hashed_password = sha1($password);
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email AND mot_de_passe = :password";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $hashed_password);
        $stmt->execute();
        return $stmt;
    }
}
