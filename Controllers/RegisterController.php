<?php
session_start();
require_once '../config/Database.php';
require_once '../Models/Mutilisateur.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enregistre'])) {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $mdp = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // Vérification des mots de passe
    if ($mdp !== $confirm) {
        $_SESSION['alert'] = "Les mots de passe ne correspondent pas.";
        header("Location: ../views/register.php");
        exit;
    }

    $db = (new Database())->connect();
    $user = new User($db);

    // Vérifie si l'e-mail existe
    $stmt = $user->read_users_by_email($email);
    if ($stmt->rowCount() > 0) {
        $_SESSION['alert'] = "Cet email est déjà utilisé.";
        header("Location: ../views/register.php");
        exit;
    }

    // Déterminer le rôle : admin si nom=admin ET mdp=admin
    $role = ($nom === 'admin' && $mdp === 'admin') ? 'admin' : 'client';

    // Enregistrer l'utilisateur
    $user->setNom($nom);
    $user->setEmail($email);
    $user->setMdp($mdp);

    $query = "INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (:nom, :email, :mdp, :role)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':mdp', sha1($mdp)); // ou password_hash pour + sécurisé
    $stmt->bindParam(':role', $role);

    if ($stmt->execute()) {
        $_SESSION['alert'] = "Inscription réussie ! Connecte-toi.";
        header("Location: ../views/connexion.php");
    } else {
        $_SESSION['alert'] = "Erreur lors de l'inscription.";
        header("Location: ../views/register.php");
    }
}
?>
