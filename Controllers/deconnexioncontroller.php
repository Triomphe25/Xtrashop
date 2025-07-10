<?php
session_start();

// Détruire toutes les données de la session
session_unset();
session_destroy();

// Rediriger vers la page d'accueil ou de connexion
header("Location: ../Views/connexion.php");
exit;
