<?php
include("../Models/Mutilisateur.php");
include("../config/Database.php");

class LoginController {
    public function login() {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['connexion'])) {
            session_start(); // Démarrer la session ici

            $db = (new Database())->connect();
            $user = new User($db);

            $email = htmlspecialchars($_POST['email']);
            $password = htmlspecialchars($_POST['password']);

            $stmt = $user->login_user($email, $password);

            if ($stmt->rowCount() > 0) {
                $_SESSION['user'] = $stmt->fetch(PDO::FETCH_ASSOC);
                $_SESSION['alert'] = "✅ Connexion réussie.";
                header("Location: ../Views/connexion.php"); // page d'accueil après connexion
                exit();
            } else {
                $_SESSION['alert'] = "❌ Email ou mot de passe incorrect.";
                header("Location: ../Views/login.php");
                exit();
            }
        }
    }
}

$controller = new LoginController();
$controller->login();
