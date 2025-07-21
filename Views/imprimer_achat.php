<?php
require_once '../config/Database.php';

if (!isset($_GET['id'])) {
    die("ID achat manquant.");
}

$id_achat = intval($_GET['id']);
$db = new Database();
$conn = $db->connect();

// Récupération des infos achat
$stmt = $conn->prepare("SELECT * FROM achats WHERE id = ?");
$stmt->execute([$id_achat]);
$achat = $stmt->fetch(PDO::FETCH_ASSOC);

// Récupération des produits liés
$stmt = $conn->prepare("
    SELECT p.nom, ap.quantite, ap.prix_unitaire
    FROM achats_produits ap
    JOIN produits p ON ap.produit_id = p.id
    WHERE ap.achat_id = ?
");
$stmt->execute([$id_achat]);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ticket de caisse</title>
  <style>
    body {
      font-family: monospace;
      max-width: 300px;
      margin: auto;
    }

    .ticket {
      border: 1px solid #000;
      padding: 10px;
      box-shadow: 0 0 5px #0002;
    }

    .ticket h2, .ticket p {
      text-align: center;
      margin: 0;
    }

    .produit {
      display: flex;
      justify-content: space-between;
      margin: 5px 0;
    }

    .total {
      border-top: 1px dashed #000;
      margin-top: 10px;
      padding-top: 10px;
      font-weight: bold;
      display: flex;
      justify-content: space-between;
    }

    @media print {
      .no-print {
        display: none;
      }
    }
  </style>
</head>
<body>
  <div class="ticket">
    <h2>SHOP: UNILUK</h2>
    <p>Adresse: Av. Nkulumba 10</p>
    <p>TEL: +243 00000000</p>
    <p>DATE: <?= date('d/m/Y', strtotime($achat['date_achat'])) ?></p>
    <hr>

    <?php foreach ($produits as $prod): ?>
      <div class="produit">
        <span><?= $prod['nom'] ?> x<?= $prod['quantite'] ?></span>
        <span><?= number_format($prod['prix_unitaire'] * $prod['quantite'], 2) ?>$</span>
      </div>
    <?php endforeach; ?>

    <div class="total">
      <span>TOTAL</span>
      <span><?= number_format($achat['total'], 2) ?>$</span>
    </div>

    <p style="text-align:center;">MERCI !</p>
    <p style="text-align:center;">--------------------</p>
  </div>

  <div class="no-print" style="text-align:center; margin-top:20px;">
    <button onclick="window.print()">Imprimer</button>
  </div>
</body>
</html>
