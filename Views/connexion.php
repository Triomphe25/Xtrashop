<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body >
    <?php
    session_start();
  require 'header.php';

if (isset($_SESSION['alert'])) {
    echo "<script>alert('" . addslashes($_SESSION['alert']) . "');</script>";
    unset($_SESSION['alert']);
}
?>

    <section class="bg-gray-100 flex items-center justify-center min-h-screen">
        <div class="bg-white p-8 rounded shadow-md w-full max-w-sm">
    <h2 class="text-2xl font-bold mb-6 text-center text-orange-500">Se connecter</h2>
    <form method="POST" action="../Controllers/Logincontroller.php">
      <input type="email" name="email" required class="w-full p-2 mb-4 border rounded">
      <input type="password" name="password" placeholder="Mot de passe" class="w-full p-2 mb-4 border rounded">
      <button type="submit" class="w-full bg-orange-500 text-white py-2 rounded hover:bg-orange-600">Connexion</button>
    </form>
    <p class="text-sm mt-4 text-center">Pas de compte ? <a href="register.php" class="text-orange-500 hover:underline">Créer un compte</a></p>
  </div>
    </section>
<?php require 'footer.php';?>
  
</body>
</html>
