<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'gestionstock';
    private $username = 'root';
    private $password = '0804';
    public $conn;

    public function connect() {
        try {
            $this->conn = new PDO("mysql:host=$this->host;dbname=$this->db_name",
                                  $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Erreur connexion : " . $e->getMessage());
        }
        return $this->conn;
    }
}
