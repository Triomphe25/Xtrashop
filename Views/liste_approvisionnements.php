<?php
$page_title = "liste des approvisionnement";

ob_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once '../config/Database.php';

$db = new Database();
$conn = $db->connect();

// Récupérer les approvisionnements avec nombre de produits et date
$stmt = $conn->prepare("
    SELECT a.id, a.date_appro, a.commentaire, COUNT(ap.id) AS nb_produits
    FROM approvisionnements a
    LEFT JOIN approvisionnements_produits ap ON ap.id_appro = a.id
    GROUP BY a.id
    ORDER BY a.date_appro DESC
");
$stmt->execute();
$approvisionnements = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Historique des Approvisionnements</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4 sm:p-6">

    <div class="max-w-6xl mx-auto">
        <h1 class="text-2xl sm:text-3xl font-bold mb-6 text-center sm:text-left">Historique des Approvisionnements</h1>

        <!-- Tableau responsive -->
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-200 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="p-4">Date</th>
                        <th class="p-4">Commentaire</th>
                        <th class="p-4">Nombre de produits</th>
                        <th class="p-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($approvisionnements as $a): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-4 whitespace-nowrap"><?= htmlspecialchars($a['date_appro']) ?></td>
                        <td class="p-4"><?= htmlspecialchars($a['commentaire']) ?></td>
                        <td class="p-4"><?= intval($a['nb_produits']) ?></td>
                        <td class="p-4">
                            <a href="detail_approvisionnement.php?id=<?= $a['id'] ?>"
                               class="text-blue-600 hover:underline">
                               Voir détails
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if (empty($approvisionnements)): ?>
                    <tr>
                        <td colspan="4" class="text-center p-6 text-gray-500">
                            Aucun approvisionnement trouvé.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Lien retour -->
        <div class="mt-6 text-center sm:text-left">
            <a href="liste_produits.php" class="text-blue-600 hover:underline">&larr; Retour à la liste des produits</a>
        </div>
    </div>

<?php
$page_content = ob_get_clean();
require 'admin_layout.php';
?>
