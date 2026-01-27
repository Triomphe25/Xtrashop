<?php
// Views/validation_paiement.php
session_start();

if (!isset($_SESSION['id']) || empty($_SESSION['panier'])) {
    header("Location: index.php");
    exit();
}

// Si erreur précédente, récupérer le message
$erreur_message = '';
if (isset($_SESSION['erreur_paiement'])) {
    $erreur_message = $_SESSION['erreur_paiement'];
    unset($_SESSION['erreur_paiement']);
}

$total = $_GET['total'] ?? 0;
$compte_utilisateur = $_SESSION['numero_compte'] ?? null;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validation du Paiement - XtraShop</title>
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
                    <a href="panier.php" class="text-gray-700 hover:text-orange-500">
                        <i class="fas fa-shopping-cart"></i>
                    </a>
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
        
        <!-- Étape de progression -->
        <div class="mb-12">
            <div class="flex items-center justify-center">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold">1</div>
                    <div class="ml-2 text-orange-500 font-semibold">Panier</div>
                </div>
                <div class="w-16 h-1 bg-orange-500 mx-4"></div>
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold">2</div>
                    <div class="ml-2 text-orange-500 font-semibold">Validation</div>
                </div>
                <div class="w-16 h-1 bg-gray-300 mx-4"></div>
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center text-gray-500 font-bold">3</div>
                    <div class="ml-2 text-gray-500">Confirmation</div>
                </div>
            </div>
        </div>
        
        <!-- Message d'erreur -->
        <?php if (!empty($erreur_message)): ?>
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle text-red-500 mr-3"></i>
                <div>
                    <h4 class="font-semibold text-red-800">Erreur de paiement</h4>
                    <p class="text-red-700"><?= htmlspecialchars($erreur_message) ?></p>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="md:flex">
                <!-- Récapitulatif de la commande -->
                <div class="md:w-1/2 p-8 border-r border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Récapitulatif de votre commande</h2>
                    
                    <!-- Liste des produits -->
                    <div class="space-y-4 mb-6">
                        <?php
                        require_once '../config/Database.php';
                        $db = new Database();
                        $conn = $db->connect();
                        
                        foreach ($_SESSION['panier'] as $produit_id => $quantite):
                            // Jointure avec votre table photos (id, images, id_prod)
                            $stmt = $conn->prepare("
                                SELECT p.nom, p.prix_unitaire, ph.images as photo_url
                                FROM produits p 
                                LEFT JOIN photos ph ON p.id = ph.id_prod 
                                WHERE p.id = ? 
                                LIMIT 1
                            ");
                            $stmt->execute([$produit_id]);
                            $produit = $stmt->fetch(PDO::FETCH_ASSOC);
                            
                            if ($produit):
                                $sous_total = $produit['prix_unitaire'] * $quantite;
                        ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <!-- Affichage de la photo depuis votre table photos -->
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
                                    <p class="text-sm text-gray-600">Quantité: <?= $quantite ?></p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-800"><?= number_format($sous_total, 2, ',', ' ') ?> €</p>
                                <p class="text-sm text-gray-600"><?= number_format($produit['prix_unitaire'], 2, ',', ' ') ?> € l'unité</p>
                            </div>
                        </div>
                        <?php endif; endforeach; ?>
                    </div>
                    
                    <!-- Total -->
                    <div class="border-t border-gray-200 pt-6">
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Sous-total</span>
                            <span class="font-semibold"><?= number_format($total, 2, ',', ' ') ?> €</span>
                        </div>
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Frais de livraison</span>
                            <span class="font-semibold">0,00 €</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold mt-4 pt-4 border-t border-gray-200">
                            <span>Total à payer</span>
                            <span class="text-orange-500"><?= number_format($total, 2, ',', ' ') ?> €</span>
                        </div>
                    </div>
                </div>
                
                <!-- Formulaire de paiement -->
                <div class="md:w-1/2 p-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Validation du paiement</h2>
                    
                    <form action="../Controllers/traiter_commande.php" method="POST" id="paiementForm">
                        <!-- Informations sur le compte -->
                        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                                <h4 class="font-semibold text-blue-800">Informations importantes</h4>
                            </div>
                            <p class="text-sm text-blue-700">
                                Votre compte bancaire sera débité de <span class="font-bold"><?= number_format($total, 2, ',', ' ') ?> €</span>.
                                Le paiement est simulé avec un taux de succès de 85%.
                            </p>
                        </div>
                        
                        <!-- Numéro de compte -->
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2" for="numero_compte">
                                Numéro de compte bancaire *
                            </label>
                            
                            <?php if ($compte_utilisateur): ?>
                            <!-- Si l'utilisateur a déjà un compte en session -->
                            <div class="mb-3 p-4 bg-green-50 border border-green-200 rounded-lg">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-semibold text-green-800">Votre compte principal</p>
                                        <p class="text-sm text-green-700"><?= htmlspecialchars($compte_utilisateur) ?></p>
                                        <p class="text-xs text-gray-600 mt-1">
                                            Solde: <?= number_format($_SESSION['solde'] ?? 0, 2, ',', ' ') ?> €
                                        </p>
                                    </div>
                                    <button type="button" onclick="changerCompte()" class="text-sm text-orange-500 hover:text-orange-600">
                                        Changer
                                    </button>
                                </div>
                            </div>
                            
                            <input type="hidden" name="numero_compte" id="numero_compte" value="<?= htmlspecialchars($compte_utilisateur) ?>">
                            
                            <div id="autreCompte" class="hidden">
                            <?php endif; ?>
                            
                                <input type="text" 
                                       name="numero_compte_input" 
                                       id="numero_compte_input"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                                       placeholder="Entrez votre numéro de compte"
                                       required
                                       value="<?= $compte_utilisateur ? htmlspecialchars($compte_utilisateur) : '' ?>">
                                <p class="text-sm text-gray-500 mt-2">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    Ce numéro doit correspondre à votre compte bancaire XtraShop.
                                </p>
                            
                            <?php if ($compte_utilisateur): ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Conditions -->
                        <div class="mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="conditions" id="conditions" required
                                       class="h-4 w-4 text-orange-500 border-gray-300 rounded focus:ring-orange-500">
                                <span class="ml-2 text-gray-700">
                                    J'accepte les conditions et confirme que les fonds sont disponibles sur mon compte.
                                </span>
                            </label>
                        </div>
                        
                        <!-- Boutons -->
                        <div class="flex space-x-4">
                            <a href="panier.php" 
                               class="flex-1 text-center border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50 transition font-semibold">
                                <i class="fas fa-arrow-left mr-2"></i> Retour au panier
                            </a>
                            
                            <button type="submit" 
                                    id="validerBtn"
                                    class="flex-1 bg-orange-500 text-white px-6 py-3 rounded-lg hover:bg-orange-600 transition font-semibold">
                                <i class="fas fa-lock mr-2"></i> Valider et payer
                            </button>
                        </div>
                    </form>
                    
                    <!-- Sécurité -->
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h4 class="font-semibold text-gray-800 mb-3">Paiement sécurisé</h4>
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center">
                                <i class="fas fa-shield-alt text-green-500 mr-2"></i>
                                <span class="text-sm text-gray-600">Paiement 100% sécurisé</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-sim-card text-blue-500 mr-2"></i>
                                <span class="text-sm text-gray-600">Simulation bancaire</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
    
    <script>
        function changerCompte() {
            const autreCompteDiv = document.getElementById('autreCompte');
            if (autreCompteDiv) {
                autreCompteDiv.classList.remove('hidden');
                
                // Créer un nouvel input pour le numéro de compte
                const hiddenInput = document.getElementById('numero_compte');
                if (hiddenInput) {
                    hiddenInput.value = document.getElementById('numero_compte_input').value;
                }
            }
        }
        
        // Mettre à jour le champ caché quand l'input change
        const numeroCompteInput = document.getElementById('numero_compte_input');
        if (numeroCompteInput) {
            numeroCompteInput.addEventListener('input', function(e) {
                const hiddenInput = document.getElementById('numero_compte');
                if (hiddenInput) {
                    hiddenInput.value = e.target.value;
                }
            });
        }
        
        // Validation du formulaire
        const paiementForm = document.getElementById('paiementForm');
        if (paiementForm) {
            paiementForm.addEventListener('submit', function(e) {
                const conditions = document.getElementById('conditions');
                const btnValider = document.getElementById('validerBtn');
                
                if (!conditions || !conditions.checked) {
                    e.preventDefault();
                    alert('Veuillez accepter les conditions générales.');
                    return;
                }
                
                // Désactiver le bouton pour éviter les doubles clics
                if (btnValider) {
                    btnValider.disabled = true;
                    btnValider.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Traitement en cours...';
                }
            });
        }
    </script>
    
</body>
</html>