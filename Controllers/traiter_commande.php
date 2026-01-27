<?php
// Controllers/traiter_commande.php
session_start();
require_once '../config/Database.php';

if (!isset($_SESSION['id']) || empty($_SESSION['panier'])) {
    header("Location: ../Views/index.php");
    exit();
}

// Vérifier que le formulaire a été soumis
if (!isset($_POST['numero_compte']) || !isset($_POST['conditions'])) {
    header("Location: ../Views/panier.php");
    exit();
}

$user_id = $_SESSION['id'];
$numero_compte = trim($_POST['numero_compte']);
$date_achat = date('Y-m-d H:i:s');

$db = new Database();
$conn = $db->connect();

try {
    $conn->beginTransaction();

    // 1. Calculer le total
    $total = 0;
    foreach ($_SESSION['panier'] as $produit_id => $quantite) {
        $stmt = $conn->prepare("SELECT prix_unitaire FROM produits WHERE id = ?");
        $stmt->execute([$produit_id]);
        $produit = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$produit) {
            throw new Exception("Produit introuvable avec l'ID : $produit_id");
        }

        $total += $produit['prix_unitaire'] * $quantite;
    }

    // 2. Vérifier le compte bancaire
    $stmt = $conn->prepare("
        SELECT c.id, c.solde, c.user_id 
        FROM comptes c 
        WHERE c.numero_compte = ? AND c.user_id = ?
    ");
    $stmt->execute([$numero_compte, $user_id]);
    $compte = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$compte) {
        throw new Exception("Numéro de compte invalide ou ne vous appartient pas.");
    }

    // 3. Vérifier le solde
    if ($compte['solde'] < $total) {
        // Enregistrer une transaction refusée
        $insertTransaction = $conn->prepare("
            INSERT INTO transactions (compte_id, type, montant, description, statut, date_transaction)
            VALUES (?, 'paiement', ?, 'Paiement refusé - Solde insuffisant pour commande', 'echoue', NOW())
        ");
        $insertTransaction->execute([$compte['id'], $total]);
        
        throw new Exception("Solde insuffisant. Votre solde: " . $compte['solde'] . " €, Montant commande: " . $total . " €");
    }

    // 4. Simuler le paiement (85% de succès)
    $paiement_reussi = rand(1, 100) <= 85;

    if (!$paiement_reussi) {
        // Enregistrer une transaction échouée
        $insertTransaction = $conn->prepare("
            INSERT INTO transactions (compte_id, type, montant, description, statut, date_transaction)
            VALUES (?, 'paiement', ?, 'Paiement échoué - Refusé par la banque', 'echoue', NOW())
        ");
        $insertTransaction->execute([$compte['id'], $total]);
        
        throw new Exception("Paiement refusé par la banque. Veuillez réessayer.");
    }

    // 5. Débiter le compte
    $nouveau_solde = $compte['solde'] - $total;
    $updateSolde = $conn->prepare("UPDATE comptes SET solde = ? WHERE id = ?");
    $updateSolde->execute([$nouveau_solde, $compte['id']]);

    // 6. Enregistrer la transaction réussie
    $reference = 'PAY-' . date('YmdHis') . '-' . strtoupper(substr(md5(uniqid()), 0, 8));
    $insertTransaction = $conn->prepare("
        INSERT INTO transactions (compte_id, type, montant, description, statut, reference, date_transaction)
        VALUES (?, 'paiement', ?, 'Paiement pour commande en ligne', 'reussi', ?, NOW())
    ");
    $insertTransaction->execute([$compte['id'], $total, $reference]);

    // 7. Créer l'achat (table achats)
    $insertAchat = $conn->prepare("
        INSERT INTO achats (id_user, date_achat, total, statut, reference_paiement, compte_id)
        VALUES (?, ?, ?, 'paye', ?, ?)
    ");
    $insertAchat->execute([$user_id, $date_achat, $total, $reference, $compte['id']]);
    $id_achat = $conn->lastInsertId();

    // 8. Enregistrer les produits et diminuer le stock
    foreach ($_SESSION['panier'] as $produit_id => $quantite) {
        // Vérifier le stock
        $check = $conn->prepare("
            SELECT s.quantite, p.nom, p.prix_unitaire 
            FROM stock s 
            JOIN produits p ON s.produit_id = p.id
            WHERE s.produit_id = ?
        ");
        $check->execute([$produit_id]);
        $stockData = $check->fetch(PDO::FETCH_ASSOC);

        if (!$stockData || $stockData['quantite'] < $quantite) {
            $nomProduit = $stockData['nom'] ?? "Produit inconnu";
            
            // Annuler la transaction et rembourser
            $conn->rollBack();
            
            // Rembourser le compte
            $rembourser = $conn->prepare("UPDATE comptes SET solde = solde + ? WHERE id = ?");
            $rembourser->execute([$total, $compte['id']]);
            
            // Enregistrer transaction de remboursement
            $insertRemboursement = $conn->prepare("
                INSERT INTO transactions (compte_id, type, montant, description, statut, date_transaction)
                VALUES (?, 'remboursement', ?, 'Remboursement - Stock insuffisant', 'reussi', NOW())
            ");
            $insertRemboursement->execute([$compte['id'], $total]);
            
            throw new Exception("Stock insuffisant pour le produit : \"$nomProduit\". Votre compte a été remboursé.");
        }

        // Insérer dans achats_produits
        $insertProduit = $conn->prepare("
            INSERT INTO achats_produits (id_achat, id_produit, quantite, prix_unitaire)
            VALUES (?, ?, ?, ?)
        ");
        $insertProduit->execute([$id_achat, $produit_id, $quantite, $stockData['prix_unitaire']]);

        // Diminuer le stock
        $updateStock = $conn->prepare("
            UPDATE stock 
            SET quantite = quantite - ? 
            WHERE produit_id = ?
        ");
        $updateStock->execute([$quantite, $produit_id]);
    }

    // 9. Vider le panier et mettre à jour la session
    unset($_SESSION['panier']);
    $_SESSION['solde'] = $nouveau_solde;

    $conn->commit();

    // 10. Rediriger vers la confirmation
    header("Location: ../Views/confirmation_commande.php?id=" . $id_achat . "&ref=" . $reference);
    exit();

} catch (Exception $e) {
    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }
    
    $_SESSION['erreur_paiement'] = $e->getMessage();
    header("Location: ../Views/validation_paiement.php?total=" . $total . "&erreur=1");
    exit();
}
?>