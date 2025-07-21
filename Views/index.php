<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
</head>

<body>
    <?php
     session_start();
  require 'header.php';
    ?>

    <main class="p-4">
       <?php
        require 'boutique.php';
       ?>

    </main>
    <?php require 'footer.php';
    ?>
</body>

</html>