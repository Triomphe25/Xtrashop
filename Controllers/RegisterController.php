<?php
// Controllers/Cinscription.php (mis à jour)
session_start();
require_once '../config/Database.php';
require_once '../Models/Mutilisateur.php';
require_once '../Controllers/Ccompte.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enregistre'])) {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $mdp = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // Vérification des mots de passe
    if ($mdp !== $confirm) {
        $_SESSION['alert'] = "Les mots de passe ne correspondent pas.";
        header("Location: ../Views/register.php");
        exit;
    }

    $db = (new Database())->connect();
    $user = new User($db);

    // Vérifie si l'e-mail existe
    $stmt = $user->read_users_by_email($email);
    if ($stmt->rowCount() > 0) {
        $_SESSION['alert'] = "Cet email est déjà utilisé.";
        header("Location: ../Views/register.php");
        exit;
    }

    // Déterminer le rôle
    $role = ($nom === 'admin' && $mdp === 'admin') ? 'admin' : 'client';

    // Créer l'utilisateur
    $user->setNom($nom);
    $user->setEmail($email);
    $user->setMdp($mdp);
    $user->setRole($role);

    $user_id = $user->register_user();

    if ($user_id) {
        // Créer automatiquement un compte bancaire pour l'utilisateur
        $compteController = new CompteController($db);
        $compte_id = $compteController->createForNewUser($user_id);
        
        if ($compte_id) {
            $_SESSION['alert'] = "Inscription réussie ! Votre compte bancaire a été créé avec un solde initial.";
            header("Location: ../Views/connexion.php");
        } else {
            $_SESSION['alert'] = "Utilisateur créé mais erreur lors de la création du compte.";
            header("Location: ../Views/register.php");
        }
    } else {
        $_SESSION['alert'] = "Erreur lors de l'inscription.";
        header("Location: ../Views/register.php");
    }
    exit;
}
?>