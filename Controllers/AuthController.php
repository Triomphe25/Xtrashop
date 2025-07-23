<?php
session_start();
require_once '../config/Database.php';
require_once '../Models/Mutilisateur.php';

$db = (new Database())->connect();
$user = new User($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'register') {
        $nom = $_POST['nom'];
        $email = $_POST['email'];
        $mdp = $_POST['mdp'];

        // Vérifie si email existe déjà
        $stmt = $user->read_users_by_email($email);
        if ($stmt->rowCount() > 0) {
            echo "<script>alert('Email déjà utilisé'); history.back();</script>";
            exit;
        }

        // Détermine le rôle automatiquement
        $role = ($nom === 'admin' && $mdp === 'admin') ? 'admin' : 'client';

        // Enregistre l'utilisateur
        $user->setNom($nom);
        $user->setEmail($email);
        $user->setMdp($mdp);

        $query = "INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (:nom, :email, :mdp, :role)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":nom", $nom);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":mdp", sha1($mdp));
        $stmt->bindParam(":role", $role);

        if ($stmt->execute()) {
            echo "<script>alert('Inscription réussie'); window.location.href='../login.php';</script>";
        } else {
            echo "<script>alert('Erreur lors de l\'inscription'); history.back();</script>";
        }

    } elseif ($action === 'login') {
        $email = $_POST['email'];
        $mdp = $_POST['mdp'];

        $stmt = $user->login_user($email, $mdp);
        if ($stmt->rowCount() === 1) {
            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            // ✅ Correction ici : stocker toutes les infos dans $_SESSION['user']
            $_SESSION['user'] = [
                'id' => $data['id'],
                'nom' => $data['nom'],
                'email' => $data['email'],
                'role' => $data['role']
            ];

            // Rediriger selon le rôle
            if ($data['role'] === 'admin') {
                header('Location: ../admin/dashboard.php');
            } else {
                header('Location: ../client/accueil.php');
            }
            exit;
        } else {
            echo "<script>alert('Email ou mot de passe incorrect'); history.back();</script>";
        }
    }
}
?>
