    <?php
    $page_title = "Liste des commandes";

    ob_start();
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    // ✅ Démarrer la session avant toute sortie
    session_start();

    if (!isset($_SESSION['user'])) {
        // Redirection avec message de sécurité
        header("Location: ../login.php?message=veuillez-vous-connecter");
        exit;
    }

    $user = $_SESSION['user'];
    $userId = $user['id'];

    // ✅ Récupérer les infos de l'utilisateur connecté
    // $user = $_SESSION['user'];
    // $userId = $user['id'];

    require_once '../config/Database.php';

    $db = new Database();
    $conn = $db->connect();

    // ✅ Requête pour récupérer les commandes liées à l'utilisateur
    $stmt = $conn->prepare("
        SELECT a.id, a.date_achat, a.total, COUNT(ap.id) AS nb_produits 
        FROM achats a
        LEFT JOIN achats_produits ap ON ap.id_achat = a.id
        WHERE a.id_user = :id_user
        GROUP BY a.id
        ORDER BY a.date_achat DESC
    ");
    $stmt->execute([':id_user' => $userId]);
    $commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8" />
        <title>Liste des Commandes</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 p-4 sm:p-6 min-h-screen">

        <div class="max-w-6xl mx-auto">
            <h1 class="text-2xl sm:text-3xl font-bold mb-6 text-center sm:text-left">Mes Commandes</h1>

            <!-- Tableau responsive -->
            <div class="overflow-x-auto bg-white rounded-lg shadow">
                <table class="min-w-full text-sm text-left">
                    <thead class="bg-gray-200 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="p-4">Date</th>
                            <th class="p-4">Total</th>
                            <th class="p-4">Nombre de produits</th>
                            <th class="p-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($commandes)): ?>
                            <?php foreach ($commandes as $commande): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-4 whitespace-nowrap"><?= htmlspecialchars($commande['date_achat']) ?></td>
                                <td class="p-4"><?= number_format($commande['total'], 2) ?> €</td>
                                <td class="p-4"><?= intval($commande['nb_produits']) ?></td>
                                <td class="p-4">
                                    <a href="detail_commande.php?id=<?= $commande['id'] ?>"
                                    class="text-blue-600 hover:underline">
                                    Voir détails
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center p-6 text-gray-500">
                                Aucune commande trouvée.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Lien retour -->
            <div class="mt-6 text-center sm:text-left">
                <a href="liste_produits.php" class="text-blue-600 hover:underline">&larr; Retour à la boutique</a>
            </div>
        </div>

    <?php
    $page_content = ob_get_clean();
    require 'admin_layout.php'; // ✅ Ou 'client_layout.php' selon le rôle
    ?>
