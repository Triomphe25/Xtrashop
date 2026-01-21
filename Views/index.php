<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique</title>
</head>
<body>
    <?php
    session_start();
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
            // Page spéciale pour l’admin
            require 'admin_layout.php';
        } else {
    require 'header.php';
    ?>

    <main class="p-4">
        <?php
        // Vérifie si un utilisateur est connecté et s’il est admin
        
            // Page boutique classique
            require 'boutique.php';
        
        ?>
    </main>

    <?php require 'footer.php'; }?>
</body>
</html>

