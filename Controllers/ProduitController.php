<?php
include("../Models/index.php");
include("../config/db_connexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $produit = new Produit($db); // Nom de classe avec majuscule

        // Récupérer les données JSON envoyées
        $data = json_decode(file_get_contents("php://input"));

        if (!empty($data->nom) && !empty($data->description) && !empty($data->images)) {
            // Affecter les valeurs aux attributs
            $produit->setNom($data->nom);
            $produit->setDescription($data->description);
            $produit->setImage($data->images);

            // Sauvegarder dans la base de données
            if ($produit->save_product()) {
                echo json_encode(["message" => "Produit inséré avec succès"]);
            } else {
                echo json_encode(["message" => "Échec de l'insertion"]);
            }
        } else {
            echo json_encode(["message" => "Champs requis manquants"]);
        }

    } catch (PDOException $e) {
        echo json_encode(["message" => "Erreur : " . $e->getMessage()]);
    }
} else {
    echo json_encode(["message" => "Méthode non autorisée pour l'insertion"]);
}
?>
