<?php
// transactions.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id'])) {
    header("Location: connexion.php");
    exit;
}

require_once '../config/Database.php';
require_once '../Controllers/Ccompte.php';

$db = (new Database())->connect();
$compteController = new CompteController($db);

// Récupérer toutes les transactions
$historique = $compteController->getHistorique($_SESSION['id']);

// Récupérer les statistiques
$stats = [
    'total' => 0,
    'depenses' => 0,
    'revenus' => 0
];

foreach ($historique as $transaction) {
    $montant = $transaction['montant'] ?? 0;
    $type = $transaction['type'] ?? '';
    
    $stats['total']++;
    
    if (in_array($type, ['paiement', 'virement', 'retrait'])) {
        $stats['depenses'] += $montant;
    } elseif ($type === 'depot') {
        $stats['revenus'] += $montant;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Transactions - XtraShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    
    <!-- Inclusion de la navbar -->
    <?php require 'header.php'; ?>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-12">
        
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Mes Transactions</h1>
                    <p class="text-gray-600 mt-2">Historique complet de vos opérations bancaires</p>
                </div>
                <div class="flex space-x-4">
                    <a href="compte_bancaire.php" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i> Retour au compte
                    </a>
                    <a href="simuler_paiement.php" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 flex items-center">
                        <i class="fas fa-plus-circle mr-2"></i> Nouvelle simulation
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-exchange-alt text-orange-500 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total transactions</p>
                        <p class="text-2xl font-bold text-gray-800"><?= $stats['total'] ?></p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-arrow-down text-green-500 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Revenus totaux</p>
                        <p class="text-2xl font-bold text-green-600">+<?= number_format($stats['revenus'], 2, ',', ' ') ?> €</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-arrow-up text-red-500 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Dépenses totales</p>
                        <p class="text-2xl font-bold text-red-600">-<?= number_format($stats['depenses'], 2, ',', ' ') ?> €</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Filtres -->
        <div class="bg-white rounded-xl shadow p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Filtrer les transactions</h3>
            <div class="flex flex-wrap gap-4">
                <select class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                    <option>Toutes les catégories</option>
                    <option>Paiements</option>
                    <option>Virements</option>
                    <option>Dépôts</option>
                    <option>Retraits</option>
                </select>
                
                <select class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                    <option>Tous les statuts</option>
                    <option>Réussi</option>
                    <option>En attente</option>
                    <option>Échoué</option>
                </select>
                
                <input type="date" class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                <input type="date" class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                
                <button class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600">
                    <i class="fas fa-filter mr-2"></i> Appliquer
                </button>
                
                <button class="border border-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-50">
                    <i class="fas fa-redo mr-2"></i> Réinitialiser
                </button>
            </div>
        </div>
        
        <!-- Liste des transactions -->
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <?php if (!empty($historique)): ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Description</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Montant</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Statut</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($historique as $transaction): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-500 font-mono">#<?= $transaction['id'] ?></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        <?= date('d/m/Y', strtotime($transaction['date_transaction'] ?? $transaction['created_at'] ?? '')) ?>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        <?= date('H:i', strtotime($transaction['date_transaction'] ?? $transaction['created_at'] ?? '')) ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                    $type = $transaction['type'] ?? '';
                                    $typeIcons = [
                                        'paiement' => 'fas fa-shopping-cart',
                                        'virement' => 'fas fa-exchange-alt',
                                        'depot' => 'fas fa-plus-circle',
                                        'retrait' => 'fas fa-minus-circle'
                                    ];
                                    $icon = $typeIcons[$type] ?? 'fas fa-question-circle';
                                    ?>
                                    <div class="flex items-center">
                                        <i class="<?= $icon ?> mr-2 text-gray-500"></i>
                                        <span class="text-sm font-medium text-gray-900"><?= ucfirst($type) ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($transaction['description'] ?? '') ?></div>
                                    <?php if (!empty($transaction['reference'])): ?>
                                        <div class="text-xs text-gray-500 mt-1">Réf: <?= $transaction['reference'] ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                    $montant = $transaction['montant'] ?? 0;
                                    $isDeposit = $type === 'depot';
                                    $colorClass = $isDeposit ? 'text-green-600' : 'text-red-600';
                                    $prefix = $isDeposit ? '+' : '-';
                                    ?>
                                    <span class="text-lg font-bold <?= $colorClass ?>">
                                        <?= $prefix ?><?= number_format($montant, 2, ',', ' ') ?> €
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                    $statut = $transaction['statut'] ?? 'reussi';
                                    $statutConfig = [
                                        'reussi' => ['bg-green-100 text-green-800', 'fas fa-check-circle'],
                                        'en_attente' => ['bg-yellow-100 text-yellow-800', 'fas fa-clock'],
                                        'echoue' => ['bg-red-100 text-red-800', 'fas fa-times-circle'],
                                        'simule' => ['bg-purple-100 text-purple-800', 'fas fa-flask']
                                    ];
                                    list($statutClass, $statutIcon) = $statutConfig[$statut] ?? ['bg-gray-100 text-gray-800', 'fas fa-question-circle'];
                                    ?>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium <?= $statutClass ?>">
                                        <i class="<?= $statutIcon ?> mr-1"></i>
                                        <?= ucfirst(str_replace('_', ' ', $statut)) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex space-x-2">
                                        <button onclick="voirDetails(<?= $transaction['id'] ?>)" class="text-blue-600 hover:text-blue-800 p-1">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="telechargerRecu(<?= $transaction['id'] ?>)" class="text-green-600 hover:text-green-800 p-1">
                                            <i class="fas fa-download"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    <div class="flex justify-between items-center">
                        <div class="text-sm text-gray-700">
                            Affichage de <span class="font-semibold">1</span> à <span class="font-semibold"><?= count($historique) ?></span> sur <span class="font-semibold"><?= count($historique) ?></span> transactions
                        </div>
                        <div class="flex space-x-2">
                            <button class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">Précédent</button>
                            <button class="px-3 py-1 bg-orange-500 text-white rounded text-sm hover:bg-orange-600">1</button>
                            <button class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">Suivant</button>
                        </div>
                    </div>
                </div>
                
            <?php else: ?>
                <div class="p-12 text-center">
                    <i class="fas fa-exchange-alt text-gray-300 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Aucune transaction trouvée</h3>
                    <p class="text-gray-500 mb-6">Vous n'avez pas encore effectué d'opérations sur votre compte.</p>
                    <div class="flex justify-center space-x-4">
                        <a href="simuler_paiement.php" class="inline-flex items-center bg-orange-500 text-white px-6 py-3 rounded-lg hover:bg-orange-600 transition">
                            <i class="fas fa-play-circle mr-2"></i> Simuler une transaction
                        </a>
                        <a href="compte_bancaire.php" class="inline-flex items-center border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50 transition">
                            <i class="fas fa-arrow-left mr-2"></i> Retour au compte
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
    </div>
    
    <script>
        function voirDetails(transactionId) {
            alert('Détails de la transaction #' + transactionId);
            // Ici vous pouvez implémenter une modale ou redirection
        }
        
        function telechargerRecu(transactionId) {
            alert('Téléchargement du reçu pour la transaction #' + transactionId);
            // Ici vous pouvez générer un PDF ou télécharger un reçu
        }
        
        // Fonction pour exporter les transactions
        function exporterTransactions(format) {
            if (format === 'pdf') {
                alert('Export PDF en cours...');
            } else if (format === 'csv') {
                alert('Export CSV en cours...');
            }
        }
    </script>
    
</body>
</html>