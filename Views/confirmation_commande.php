<?php
// Views/confirmation_commande.php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}

$id_achat = $_GET['id'] ?? null;
$reference = $_GET['ref'] ?? null;

if (!$id_achat || !$reference) {
    header("Location: index.php");
    exit();
}

require_once '../config/Database.php';
$db = new Database();
$conn = $db->connect();

// Récupérer les détails de la commande
$stmt = $conn->prepare("
    SELECT a.*, c.numero_compte 
    FROM achats a
    LEFT JOIN comptes c ON a.compte_id = c.id
    WHERE a.id = ? AND a.id_user = ?
");
$stmt->execute([$id_achat, $_SESSION['id']]);
$commande = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$commande) {
    header("Location: index.php");
    exit();
}

// Récupérer les produits de la commande
$stmt = $conn->prepare("
    SELECT p.nom, ap.quantite, ap.prix_unitaire, ph.images as photo_url
    FROM achats_produits ap
    JOIN produits p ON ap.id_produit = p.id
    LEFT JOIN photos ph ON p.id = ph.id_prod
    WHERE ap.id_achat = ?
");
$stmt->execute([$id_achat]);
$produits_commande = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de Commande - XtraShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .dropdown:hover .dropdown-menu,
        .dropdown:focus-within .dropdown-menu {
            display: block;
        }
    </style>
</head>
<body class="bg-gray-100">

    <?php 
    // Inclusion de la navbar
    $navbar_path = 'navbar.php';
    if (!file_exists($navbar_path)) {
        $navbar_path = __DIR__ . '/navbar.php';
    }
    
    if (file_exists($navbar_path)) {
        include $navbar_path;
    } else {
        // Header simplifié
        ?>
        <header class="bg-white shadow-md fixed top-0 left-0 w-full z-40">
            <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
                <a href="index.php" class="text-2xl font-bold text-orange-500">XtraShop</a>
                <div class="flex items-center space-x-4">
                    <?php if (isset($_SESSION['id'])): ?>
                        <span class="text-gray-700"><?= htmlspecialchars($_SESSION['nom'] ?? '') ?></span>
                        <a href="../Controllers/deconnexioncontroller.php" class="text-gray-700 hover:text-orange-500">
                            Déconnexion
                        </a>
                    <?php else: ?>
                        <a href="connexion.php" class="text-gray-700 hover:text-orange-500">
                            <i class="fas fa-user"></i> Connexion
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </header>
        <?php
    }
    ?>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-12">
        
        <div class="bg-white rounded-xl shadow-lg p-8">
            <div class="text-center mb-8">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-check text-green-500 text-3xl"></i>
                </div>
                
                <h1 class="text-3xl font-bold text-gray-800 mb-4">Commande confirmée !</h1>
                
                <p class="text-gray-600 mb-6">
                    Votre commande a été validée et votre paiement a été accepté.
                </p>
            </div>
            
            <!-- Détails de la commande -->
            <div class="bg-gray-50 rounded-lg p-6 mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Détails de la commande</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Numéro de commande</p>
                        <p class="font-semibold text-gray-800">#<?= htmlspecialchars($id_achat) ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Référence paiement</p>
                        <p class="font-semibold text-gray-800"><?= htmlspecialchars($reference) ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Date</p>
                        <p class="font-semibold text-gray-800"><?= date('d/m/Y H:i', strtotime($commande['date_achat'])) ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Compte débité</p>
                        <p class="font-semibold text-gray-800"><?= htmlspecialchars($commande['numero_compte'] ?? '') ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total payé</p>
                        <p class="font-semibold text-green-600"><?= number_format($commande['total'], 2, ',', ' ') ?> €</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Nouveau solde</p>
                        <p class="font-semibold text-blue-600"><?= number_format($_SESSION['solde'] ?? 0, 2, ',', ' ') ?> €</p>
                    </div>
                </div>
            </div>
            
            <!-- Produits commandés -->
            <div class="mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Produits commandés</h3>
                <div class="space-y-4">
                    <?php foreach ($produits_commande as $produit): ?>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <!-- Photo du produit depuis votre table photos -->
                            <?php if (!empty($produit['photo_url'])): ?>
                            <img src="<?= htmlspecialchars($produit['photo_url']) ?>" 
                                 alt="<?= htmlspecialchars($produit['nom']) ?>" 
                                 class="w-16 h-16 object-cover rounded">
                            <?php else: ?>
                            <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center">
                                <i class="fas fa-box text-gray-400"></i>
                            </div>
                            <?php endif; ?>
                            <div class="ml-4">
                                <h4 class="font-semibold text-gray-800"><?= htmlspecialchars($produit['nom']) ?></h4>
                                <p class="text-sm text-gray-600">Quantité: <?= $produit['quantite'] ?></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-gray-800">
                                <?= number_format($produit['prix_unitaire'] * $produit['quantite'], 2, ',', ' ') ?> €
                            </p>
                            <p class="text-sm text-gray-600">
                                <?= number_format($produit['prix_unitaire'], 2, ',', ' ') ?> € l'unité
                            </p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <p class="text-gray-600 mb-8 text-center">
                Un email de confirmation vous a été envoyé (simulé). 
                Vous pouvez suivre votre commande dans votre espace personnel.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="mes_achats.php" 
                   class="inline-flex items-center bg-orange-500 text-white px-6 py-3 rounded-lg hover:bg-orange-600 transition">
                    <i class="fas fa-box mr-2"></i> Voir mes commandes
                </a>
                
                <a href="compte_bancaire.php" 
                   class="inline-flex items-center border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50 transition">
                    <i class="fas fa-university mr-2"></i> Voir mon compte
                </a>
                
                <a href="index.php" 
                   class="inline-flex items-center border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50 transition">
                    <i class="fas fa-home mr-2"></i> Retour à l'accueil
                </a>
            </div>
        </div>
        
    </div>
    
</body>
</html>