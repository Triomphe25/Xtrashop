<?php
session_start();
require_once '../config/Database.php';
require_once '../Models/Mutilisateur.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mdp = $_POST['password'];

    $db = (new Database())->connect();
    $user = new User($db);

    $stmt = $user->login_user($email, $mdp);

    if ($stmt->rowCount() === 1) {
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        $_SESSION['id'] = $data['id'];
        $_SESSION['nom'] = $data['nom'];
        $_SESSION['email'] = $data['email'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] === 'admin') {
            header("Location: ../Views/admin/dashboard.php"); 
        } else {
            header("Location: ../client/accueil.php");
        }
        exit;
    } else {
        $_SESSION['alert'] = "Email ou mot de passe incorrect.";
        header("Location: ../views/connexion.php");
        exit;
    }
}
?>
