<?php
session_start();
require_once '../config/Database.php';
require_once '../Models/Mutilisateur.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mdp = $_POST['password'];

    $db = (new Database())->connect();
    $user = new User($db);

    // Méthode directe sans utiliser login_user()
    $hashed_password = sha1($mdp);
    $query = "SELECT * FROM utilisateurs WHERE email = :email AND mot_de_passe = :password";
    
    try {
        $stmt = $db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            $_SESSION['id'] = $data['id'];
            $_SESSION['nom'] = $data['nom'];
            $_SESSION['email'] = $data['email'];
            $_SESSION['role'] = $data['role'];

            // Ajoutez les infos du compte bancaire
            $query_compte = "SELECT id, numero_compte, solde FROM comptes WHERE user_id = :user_id";
            $stmt_compte = $db->prepare($query_compte);
            $stmt_compte->bindParam(':user_id', $data['id']);
            $stmt_compte->execute();
            
            if ($compte = $stmt_compte->fetch(PDO::FETCH_ASSOC)) {
                $_SESSION['compte_id'] = $compte['id'];
                $_SESSION['numero_compte'] = $compte['numero_compte'];
                $_SESSION['solde'] = $compte['solde'];
            }

            if ($data['role'] === 'admin') {
                header("Location: ../Views/admin_layout.php"); 
            } else {
                header("Location: ../Views/index.php");
            }
            exit;
        } else {
            $_SESSION['alert'] = "Email ou mot de passe incorrect.";
            header("Location: ../Views/connexion.php");
            exit;
        }
    } catch (PDOException $e) {
        $_SESSION['alert'] = "Erreur de base de données: " . $e->getMessage();
        header("Location: ../Views/connexion.php");
        exit;
    }
}
?>