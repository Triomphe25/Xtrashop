<?php
include("../Models/Mutilisateur.php");
include("../config/Database.php");

class RegisterController {
    public function register() {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['enregistre'])) {
            $db = (new Database())->connect();
            $user = new User($db);

            $nom = htmlspecialchars($_POST['nom']);
            $email = htmlspecialchars($_POST['email']);
            $password = htmlspecialchars($_POST['password']);
            $confirm_password = htmlspecialchars($_POST['confirm_password']);

            $user->setNom($nom);
            $user->setEmail($email);
            $user->setMdp($password);

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->redirectWithAlert("❌ Email invalide.");
            }

            if ($user->read_users_by_email($email)->rowCount() > 0) {
                $this->redirectWithAlert("❌ Cet email est déjà utilisé.");
            }

            if (sha1($password) !== sha1($confirm_password)) {
                $this->redirectWithAlert("❌ Les mots de passe ne correspondent pas.");
            }

            if ($user->register_user()) {
                $this->redirectWithAlert("✅ Enregistré avec succès !");
            } else {
                $this->redirectWithAlert("❌ Échec de l'enregistrement.");
            }
        }
    }

    private function redirectWithAlert($message) {
        echo "<script>
            alert('" . addslashes($message) . "');
            window.location.href = '../Views/register.php';
        </script>";
        exit();
    }
}

$controller = new RegisterController();
$controller->register();
