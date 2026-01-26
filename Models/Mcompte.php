<?php
// Models/Mcompte.php
class Compte {
    private $conn;
    private $table = "comptes";

    private $id;
    private $user_id;
    private $numero_compte;
    private $solde;
    private $devise;
    private $type_compte;
    private $date_creation;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Getters
    public function getId() {
        return $this->id;
    }

    public function getUserId() {
        return $this->user_id;
    }

    public function getNumeroCompte() {
        return $this->numero_compte;
    }

    public function getSolde() {
        return $this->solde;
    }

    public function getDevise() {
        return $this->devise;
    }

    public function getTypeCompte() {
        return $this->type_compte;
    }

    public function getDateCreation() {
        return $this->date_creation;
    }

    // Setters
    public function setUserId($user_id) {
        $this->user_id = $user_id;
    }

    public function setSolde($solde) {
        $this->solde = $solde;
    }

    public function setDevise($devise = 'EUR') {
        $this->devise = $devise;
    }

    public function setTypeCompte($type_compte = 'courant') {
        $this->type_compte = $type_compte;
    }

    // Génère un numéro de compte unique
    private function generateAccountNumber() {
        // Format: FR76-XXXX-YYYY-ZZZZ-XXXX-XXXX-XXX
        $bank_code = '30003'; // Code banque fictif
        $branch_code = '00789'; // Code guichet fictif
        $account_number = str_pad(rand(1, 99999999999), 11, '0', STR_PAD_LEFT);
        $rib_key = rand(10, 99);
        
        return $bank_code . $branch_code . $account_number . $rib_key;
    }

    // Crée un compte pour un utilisateur
    public function createForUser($user_id, $solde_initial = 1000.00) {
        // Vérifier si l'utilisateur a déjà un compte
        $existing = $this->getByUserId($user_id);
        if (!empty($existing)) {
            return false; // L'utilisateur a déjà un compte
        }

        $this->numero_compte = $this->generateAccountNumber();
        $this->user_id = $user_id;
        $this->solde = $solde_initial;
        $this->devise = 'EUR';
        $this->type_compte = 'courant';

        $query = "INSERT INTO " . $this->table . " 
                  (user_id, numero_compte, solde, devise, type_compte, date_creation) 
                  VALUES (:user_id, :numero_compte, :solde, :devise, :type_compte, NOW())";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":numero_compte", $this->numero_compte);
        $stmt->bindParam(":solde", $this->solde);
        $stmt->bindParam(":devise", $this->devise);
        $stmt->bindParam(":type_compte", $this->type_compte);

        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return $this->id;
        }
        return false;
    }

    // Récupère un compte par user_id
    public function getByUserId($user_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $compte = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $compte['id'];
            $this->user_id = $compte['user_id'];
            $this->numero_compte = $compte['numero_compte'];
            $this->solde = $compte['solde'];
            $this->devise = $compte['devise'];
            $this->type_compte = $compte['type_compte'];
            $this->date_creation = $compte['date_creation'];
            return $compte;
        }
        return null;
    }

    // Récupère un compte par son numéro
    public function getByAccountNumber($numero_compte) {
        $query = "SELECT * FROM " . $this->table . " WHERE numero_compte = :numero_compte";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":numero_compte", $numero_compte);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return null;
    }

    // Met à jour le solde
    public function updateSolde($compte_id, $nouveau_solde) {
        $query = "UPDATE " . $this->table . " SET solde = :solde WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":solde", $nouveau_solde);
        $stmt->bindParam(":id", $compte_id);
        
        return $stmt->execute();
    }

    // Débiter un compte
    public function debiter($compte_id, $montant) {
        // Récupérer le solde actuel
        $query = "SELECT solde FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $compte_id);
        $stmt->execute();
        
        $compte = $stmt->fetch(PDO::FETCH_ASSOC);
        $solde_actuel = $compte['solde'];
        
        if ($solde_actuel >= $montant) {
            $nouveau_solde = $solde_actuel - $montant;
            return $this->updateSolde($compte_id, $nouveau_solde);
        }
        return false; // Solde insuffisant
    }

    // Créditer un compte
    public function crediter($compte_id, $montant) {
        $query = "SELECT solde FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $compte_id);
        $stmt->execute();
        
        $compte = $stmt->fetch(PDO::FETCH_ASSOC);
        $solde_actuel = $compte['solde'];
        
        $nouveau_solde = $solde_actuel + $montant;
        return $this->updateSolde($compte_id, $nouveau_solde);
    }

    // Virement entre comptes
    public function virement($compte_source, $compte_dest, $montant) {
        try {
            $this->conn->beginTransaction();
            
            // Débiter le compte source
            if (!$this->debiter($compte_source, $montant)) {
                throw new Exception("Solde insuffisant sur le compte source");
            }
            
            // Créditer le compte destination
            if (!$this->crediter($compte_dest, $montant)) {
                throw new Exception("Erreur lors du crédit du compte destination");
            }
            
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
}
?>