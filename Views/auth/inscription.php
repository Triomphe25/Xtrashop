<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Créer un compte</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body >

    <?php
        require '../header.php'
    ?>

    <section class="bg-gray-100 flex items-center justify-center min-h-screen">
        <div class="bg-white p-8 rounded shadow-md w-full max-w-sm">
    <h2 class="text-2xl font-bold mb-6 text-center text-orange-500">Créer un compte</h2>

    <form>
      <input type="text" placeholder="Nom complet" class="w-full p-2 mb-4 border rounded" required>
      <input type="email" placeholder="Email" class="w-full p-2 mb-4 border rounded" required>
      <input type="password" placeholder="Mot de passe" class="w-full p-2 mb-4 border rounded" required>
      <input type="password" placeholder="Confirmer le mot de passe" class="w-full p-2 mb-4 border rounded" required>

      <button class="w-full bg-orange-500 text-white py-2 rounded hover:bg-orange-600">S'inscrire</button>
    </form>

    <p class="text-sm mt-4 text-center">
      Déjà un compte ? <a href="connexion.php" class="text-orange-500 hover:underline">Se connecter</a>
    </p>
  </div>
    </section>

  
</body>
</html>
