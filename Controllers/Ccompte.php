<?php
// Controllers/Ccompte.php
class CompteController {
    private $db;
    private $compteModel;
    
    public function __construct($db) {
        $this->db = $db;
        require_once '../Models/Mcompte.php';
        $this->compteModel = new Compte($db);
    }

    // Crée un compte pour un nouvel utilisateur
    public function createForNewUser($user_id) {
        // Solde initial selon le rôle (admin = 5000, client = 1000)
        require_once '../Models/Mutilisateur.php';
        $userModel = new User($this->db); // Utilisez $this->db au lieu de $this->compteModel->conn
        
        $user = $userModel->getById($user_id);
        
        $solde_initial = ($user['role'] === 'admin') ? 5000.00 : 1000.00;
        
        return $this->compteModel->createForUser($user_id, $solde_initial);
    }

    // Récupère les informations du compte d'un utilisateur
    public function getUserAccount($user_id) {
        return $this->compteModel->getByUserId($user_id);
    }

    // Simule un paiement
    public function simulerPaiement($user_id, $montant, $description = "Paiement en ligne") {
        // Récupérer le compte de l'utilisateur
        $compte = $this->compteModel->getByUserId($user_id);
        
        if (!$compte) {
            return [
                'success' => false,
                'message' => 'Compte non trouvé'
            ];
        }

        // Simuler un taux de succès de 80%
        $success = rand(0, 100) <= 80;
        
        if (!$success) {
            return [
                'success' => false,
                'message' => 'Paiement refusé par la banque'
            ];
        }

        // Vérifier le solde
        if ($compte['solde'] < $montant) {
            return [
                'success' => false,
                'message' => 'Solde insuffisant'
            ];
        }

        // Effectuer le paiement
        if ($this->compteModel->debiter($compte['id'], $montant)) {
            // Enregistrer la transaction
            $this->enregistrerTransaction($compte['id'], $montant, $description);
            
            return [
                'success' => true,
                'message' => 'Paiement effectué avec succès',
                'transaction_id' => uniqid('PAY_'),
                'nouveau_solde' => $compte['solde'] - $montant,
                'montant' => $montant
            ];
        }

        return [
            'success' => false,
            'message' => 'Erreur lors du traitement du paiement'
        ];
    }

    // Virement entre comptes
    public function effectuerVirement($user_id_source, $numero_compte_dest, $montant) {
        $compte_source = $this->compteModel->getByUserId($user_id_source);
        
        if (!$compte_source) {
            return ['success' => false, 'message' => 'Compte source non trouvé'];
        }

        $compte_dest = $this->compteModel->getByAccountNumber($numero_compte_dest);
        
        if (!$compte_dest) {
            return ['success' => false, 'message' => 'Compte destination non trouvé'];
        }

        if ($compte_source['id'] === $compte_dest['id']) {
            return ['success' => false, 'message' => 'Impossible de faire un virement vers le même compte'];
        }

        if ($compte_source['solde'] < $montant) {
            return ['success' => false, 'message' => 'Solde insuffisant'];
        }

        if ($this->compteModel->virement($compte_source['id'], $compte_dest['id'], $montant)) {
            $this->enregistrerTransaction($compte_source['id'], $montant, "Virement vers " . $numero_compte_dest);
            $this->enregistrerTransaction($compte_dest['id'], $montant, "Virement reçu de " . $compte_source['numero_compte']);
            
            return [
                'success' => true,
                'message' => 'Virement effectué avec succès',
                'nouveau_solde_source' => $compte_source['solde'] - $montant
            ];
        }

        return ['success' => false, 'message' => 'Erreur lors du virement'];
    }

    private function enregistrerTransaction($compte_id, $montant, $description) {
        // Utilisez $this->db au lieu de $this->compteModel->conn
        $query = "INSERT INTO transactions (compte_id, type, montant, description, date_transaction) 
                  VALUES (:compte_id, 'paiement', :montant, :description, NOW())";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":compte_id", $compte_id);
        $stmt->bindParam(":montant", $montant);
        $stmt->bindParam(":description", $description);
        
        $stmt->execute();
    }

    // Récupère l'historique des transactions
    public function getHistorique($user_id) {
        $compte = $this->compteModel->getByUserId($user_id);
        
        if (!$compte) {
            return [];
        }

        $query = "SELECT * FROM transactions 
                  WHERE compte_id = :compte_id 
                  ORDER BY date_transaction DESC 
                  LIMIT 10";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":compte_id", $compte['id']);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>