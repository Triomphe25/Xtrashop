<?php
if (!isset($_GET['id'])) {
    die("Aucune commande sélectionnée.");
}

require_once '../config/Database.php';
$db = new Database();
$conn = $db->connect();

$commande_id = $_GET['id'];

// Récupérer les infos de la commande
$stmt_commande = $conn->prepare("SELECT * FROM achats WHERE id = ?");
$stmt_commande->execute([$commande_id]);
$commande = $stmt_commande->fetch(PDO::FETCH_ASSOC);

if (!$commande) {
    die("Commande introuvable.");
}

// Récupérer les produits associés
$stmt_produits = $conn->prepare("
    SELECT p.nom, ap.quantite, ap.prix_unitaire, (ap.quantite * ap.prix_unitaire) AS sous_total
    FROM achats_produits ap
    JOIN produits p ON ap.id_produit = p.id
    WHERE ap.id_achat = ?
");
$stmt_produits->execute([$commande_id]);
$produits = $stmt_produits->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture #<?= $commande_id ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        :root {
            --primary-color: #4f46e5;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f9fafb;
            --border: #e5e7eb;
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            background: var(--bg-light);
            padding: 30px;
        }

        .receipt {
            max-width: 400px;
            margin: 0 auto;
            background: white;
            padding: 24px;
            border-radius: 8px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .receipt h2 {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 4px;
        }

        .receipt .meta {
            text-align: center;
            font-size: 13px;
            color: var(--text-light);
            margin-bottom: 16px;
        }

        .receipt table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            margin-top: 12px;
        }

        .receipt th, .receipt td {
            padding: 8px 4px;
        }

        .receipt th {
            color: var(--text-dark);
            text-align: left;
            border-bottom: 1px dashed var(--border);
        }

        .receipt td {
            border-bottom: 1px dashed var(--border);
        }

        .total {
            margin-top: 20px;
            text-align: right;
            font-weight: bold;
            font-size: 16px;
            color: var(--primary-color);
        }

        .thank-you {
            text-align: center;
            margin-top: 16px;
            font-size: 13px;
            color: var(--text-light);
        }

        .barcode {
            text-align: center;
            font-size: 18px;
            letter-spacing: 3px;
            margin-top: 8px;
        }

        .print-btn {
            text-align: center;
            margin-top: 24px;
        }

        .print-btn button {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            border-radius: 6px;
            cursor: pointer;
        }

        .print-btn button:hover {
            background: #4338ca;
        }

        @media print {
            .print-btn {
                display: none;
            }

            body {
                background: white;
                padding: 0;
            }

            .receipt {
                box-shadow: none;
                border: none;
            }
        }
    </style>
</head>
<body>

<div class="receipt">
    <h2>XTRASHOP</h2>
    <div class="meta">
        123 Rue Pharmacie<br>
        TEL: 0123456789<br>
        Date: <?= date('d/m/Y H:i', strtotime($commande['date_achat'])) ?>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th style="text-align:right;">Qté</th>
                <th style="text-align:right;">PU</th>
                <th style="text-align:right;">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produits as $prod): ?>
            <tr>
                <td><?= htmlspecialchars($prod['nom']) ?></td>
                <td style="text-align:right;"><?= $prod['quantite'] ?></td>
                <td style="text-align:right;"><?= number_format($prod['prix_unitaire'], 2) ?></td>
                <td style="text-align:right;"><?= number_format($prod['sous_total'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="total">TOTAL : <?= number_format($commande['total'], 2) ?> €</div>
    <div class="barcode">|| ||| |||| ||| ||</div>
    <div class="thank-you">Merci pour votre achat !</div>
</div>

<div class="print-btn">
    <button onclick="window.print()">🖨️ Imprimer</button>
</div>

</body>
</html>
 