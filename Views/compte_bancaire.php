<?php
// compte_bancaire.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id'])) {
    header("Location: connexion.php");
    exit;
}

require_once '../config/Database.php';
require_once '../Models/Mcompte.php';
require_once '../Controllers/Ccompte.php';

$db = (new Database())->connect();
$compteController = new CompteController($db);

// Récupérer les informations du compte
$compte = $compteController->getUserAccount($_SESSION['id']);
$historique = $compteController->getHistorique($_SESSION['id']);

// Si pas de compte, créer un automatiquement
if (!$compte) {
    $compteController->createForNewUser($_SESSION['id']);
    $compte = $compteController->getUserAccount($_SESSION['id']);
}

// Mettre à jour la session avec les infos du compte
if ($compte) {
    $_SESSION['compte_id'] = $compte['id'];
    $_SESSION['numero_compte'] = $compte['numero_compte'];
    $_SESSION['solde'] = $compte['solde'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Compte Bancaire - XtraShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    
    <!-- Inclusion de la navbar -->
    <?php require 'header.php'; ?>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-12">
        
        <!-- Titre -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Mon Compte Bancaire</h1>
            <p class="text-gray-600 mt-2">Gérez votre compte et consultez vos transactions</p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Colonne gauche : Informations du compte -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Carte principale du compte -->
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-2xl shadow-xl p-6 text-white">
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-xl font-bold">Compte Courant</h2>
                            <p class="text-orange-100 text-sm mt-1"><?= htmlspecialchars($_SESSION['nom'] ?? 'Client') ?></p>
                        </div>
                        <div class="text-right">
                            <span class="text-3xl font-bold"><?= number_format($compte['solde'] ?? 0, 2, ',', ' ') ?> €</span>
                            <p class="text-orange-100 text-sm mt-1">Solde disponible</p>
                        </div>
                    </div>
                    
                    <div class="mt-8">
                        <p class="text-orange-100">Numéro de compte</p>
                        <p class="text-xl font-mono tracking-wider"><?= htmlspecialchars($compte['numero_compte'] ?? 'Non disponible') ?></p>
                    </div>
                    
                    <div class="flex justify-between items-center mt-8">
                        <div>
                            <p class="text-orange-100 text-sm">Type de compte</p>
                            <p class="font-semibold"><?= htmlspecialchars($compte['type_compte'] ?? 'Courant') ?></p>
                        </div>
                        <div>
                            <p class="text-orange-100 text-sm">Devise</p>
                            <p class="font-semibold"><?= htmlspecialchars($compte['devise'] ?? 'EUR') ?></p>
                        </div>
                        <div>
                            <p class="text-orange-100 text-sm">Date d'ouverture</p>
                            <p class="font-semibold"><?= date('d/m/Y', strtotime($compte['date_creation'] ?? date('Y-m-d'))) ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Actions rapides -->
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">Actions rapides</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="simuler_paiement.php" class="bg-orange-50 hover:bg-orange-100 border border-orange-200 rounded-lg p-4 text-center transition">
                            <i class="fas fa-shopping-cart text-orange-500 text-2xl mb-2"></i>
                            <p class="font-semibold text-gray-800">Simuler un paiement</p>
                            <p class="text-gray-600 text-sm mt-1">Tester un paiement fictif</p>
                        </a>
                        
                        <a href="virements.php" class="bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg p-4 text-center transition">
                            <i class="fas fa-exchange-alt text-blue-500 text-2xl mb-2"></i>
                            <p class="font-semibold text-gray-800">Faire un virement</p>
                            <p class="text-gray-600 text-sm mt-1">Transférer de l'argent</p>
                        </a>
                        
                        <a href="depot.php" class="bg-green-50 hover:bg-green-100 border border-green-200 rounded-lg p-4 text-center transition">
                            <i class="fas fa-plus-circle text-green-500 text-2xl mb-2"></i>
                            <p class="font-semibold text-gray-800">Déposer</p>
                            <p class="text-gray-600 text-sm mt-1">Ajouter des fonds</p>
                        </a>
                    </div>
                </div>
                
            </div>
            
            <!-- Colonne droite : Statistiques -->
            <div class="space-y-8">
                
                <!-- Statistiques du mois -->
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Statistiques du mois</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-arrow-up text-orange-500"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Dépenses</p>
                                    <p class="font-semibold">0,00 €</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-arrow-down text-green-500"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Revenus</p>
                                    <p class="font-semibold">0,00 €</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Informations de sécurité -->
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Sécurité</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <i class="fas fa-shield-alt text-green-500 mr-3"></i>
                            <span class="text-gray-700">Compte sécurisé</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-sim-card text-blue-500 mr-3"></i>
                            <span class="text-gray-700">Simulation de paiement</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-history text-purple-500 mr-3"></i>
                            <a href="transactions.php" class="text-orange-500 hover:text-orange-600">Historique complet →</a>
                        </div>
                    </div>
                </div>
                
            </div>
            
        </div>
        
        <!-- Dernières transactions -->
        <div class="mt-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Dernières transactions</h2>
                <a href="transactions.php" class="text-orange-500 hover:text-orange-600 font-semibold flex items-center">
                    Voir tout <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
            
            <?php if (!empty($historique)): ?>
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Description</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Montant</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Statut</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($historique as $transaction): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?= date('d/m/Y H:i', strtotime($transaction['date_transaction'] ?? $transaction['created_at'] ?? '')) ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($transaction['description'] ?? '') ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php
                                        $type = $transaction['type'] ?? '';
                                        $typeColors = [
                                            'paiement' => 'bg-orange-100 text-orange-800',
                                            'virement' => 'bg-blue-100 text-blue-800',
                                            'depot' => 'bg-green-100 text-green-800',
                                            'retrait' => 'bg-red-100 text-red-800'
                                        ];
                                        $colorClass = $typeColors[$type] ?? 'bg-gray-100 text-gray-800';
                                        ?>
                                        <span class="px-3 py-1 rounded-full text-xs font-medium <?= $colorClass ?>">
                                            <?= ucfirst($type) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php
                                        $montant = $transaction['montant'] ?? 0;
                                        $class = $type === 'depot' ? 'text-green-600 font-bold' : 'text-red-600 font-bold';
                                        $prefix = $type === 'depot' ? '+' : '-';
                                        ?>
                                        <span class="<?= $class ?>">
                                            <?= $prefix ?><?= number_format($montant, 2, ',', ' ') ?> €
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php
                                        $statut = $transaction['statut'] ?? 'reussi';
                                        $statutColors = [
                                            'reussi' => 'bg-green-100 text-green-800',
                                            'en_attente' => 'bg-yellow-100 text-yellow-800',
                                            'echoue' => 'bg-red-100 text-red-800',
                                            'simule' => 'bg-purple-100 text-purple-800'
                                        ];
                                        $statutClass = $statutColors[$statut] ?? 'bg-gray-100 text-gray-800';
                                        ?>
                                        <span class="px-3 py-1 rounded-full text-xs font-medium <?= $statutClass ?>">
                                            <?= ucfirst(str_replace('_', ' ', $statut)) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-xl shadow p-12 text-center">
                    <i class="fas fa-exchange-alt text-gray-300 text-5xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Aucune transaction</h3>
                    <p class="text-gray-500 mb-6">Vous n'avez pas encore effectué de transactions.</p>
                    <a href="simuler_paiement.php" class="inline-flex items-center bg-orange-500 text-white px-6 py-3 rounded-lg hover:bg-orange-600 transition">
                        <i class="fas fa-play-circle mr-2"></i> Simuler une transaction
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
    </div>
    
    <script>
        // Mettre à jour le solde dans la navbar
        document.addEventListener('DOMContentLoaded', function() {
            const solde = <?= $compte['solde'] ?? 0 ?>;
            // Vous pouvez mettre à jour un élément dans la navbar si nécessaire
        });
    </script>
    
</body>
</html>