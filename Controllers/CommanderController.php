<?php
session_start();
require_once '../config/Database.php';

if (!isset($_SESSION['id']) || empty($_SESSION['panier'])) {
    echo "<script>alert('Vous n\'êtes pas connecté.'); window.location.href = '../Views/index.php';</script>";
    exit();
}

$user_id = $_SESSION['id'];
$date_achat = date('Y-m-d H:i:s');

$db = new Database();
$conn = $db->connect();

try {
    // Étape 1: Vérifier si le numéro de compte est fourni
    if (!isset($_POST['numero_compte']) || empty($_POST['numero_compte'])) {
        // Rediriger vers une page de validation avec le total
        header("Location: ../Views/validation_paiement.php?total=" . urlencode(calculerTotalPanier($conn)));
        exit();
    }

    $numero_compte_saisi = trim($_POST['numero_compte']);

    $conn->beginTransaction();

    // Étape 2: Calculer le total du panier
    $total = calculerTotalPanier($conn);

    if ($total <= 0) {
        throw new Exception("Votre panier est vide ou le calcul du total a échoué.");
    }

    // Étape 3: Vérifier si le compte existe et appartient à l'utilisateur
    $stmt = $conn->prepare("
        SELECT c.id, c.solde, c.user_id 
        FROM comptes c 
        WHERE c.numero_compte = ? AND c.user_id = ?
    ");
    $stmt->execute([$numero_compte_saisi, $user_id]);
    $compte = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$compte) {
        throw new Exception("Numéro de compte invalide ou ne vous appartient pas.");
    }

    // Étape 4: Vérifier le solde
    if ($compte['solde'] < $total) {
        // Enregistrer une transaction refusée
        $insertTransaction = $conn->prepare("
            INSERT INTO transactions (compte_id, type, montant, description, statut, date_transaction)
            VALUES (?, 'paiement', ?, 'Paiement refusé - Solde insuffisant pour commande', 'echoue', NOW())
        ");
        $insertTransaction->execute([$compte['id'], $total]);
        
        throw new Exception("Solde insuffisant. Votre solde: " . $compte['solde'] . " €, Montant commande: " . $total . " €");
    }

    // Étape 5: Simuler un paiement (taux de succès 85%)
    $paiement_reussi = simulerPaiement();

    if (!$paiement_reussi) {
        // Enregistrer une transaction échouée
        $insertTransaction = $conn->prepare("
            INSERT INTO transactions (compte_id, type, montant, description, statut, date_transaction)
            VALUES (?, 'paiement', ?, 'Paiement échoué - Refusé par la banque', 'echoue', NOW())
        ");
        $insertTransaction->execute([$compte['id'], $total]);
        
        throw new Exception("Paiement refusé par la banque. Veuillez réessayer.");
    }

    // Étape 6: Débiter le compte
    $nouveau_solde = $compte['solde'] - $total;
    $updateSolde = $conn->prepare("UPDATE comptes SET solde = ? WHERE id = ?");
    $updateSolde->execute([$nouveau_solde, $compte['id']]);

    // Étape 7: Enregistrer la transaction réussie
    $reference = generateTransactionReference();
    $insertTransaction = $conn->prepare("
        INSERT INTO transactions (compte_id, type, montant, description, statut, reference, date_transaction)
        VALUES (?, 'paiement', ?, 'Paiement pour commande en ligne', 'reussi', ?, NOW())
    ");
    $insertTransaction->execute([$compte['id'], $total, $reference]);

    // Étape 8: Créer l'achat (table achats)
    $insertAchat = $conn->prepare("
        INSERT INTO achats (id_user, date_achat, total, statut, reference_paiement, compte_id)
        VALUES (?, ?, ?, 'paye', ?, ?)
    ");
    $insertAchat->execute([$user_id, $date_achat, $total, $reference, $compte['id']]);
    $id_achat = $conn->lastInsertId();

    // Étape 9: Enregistrer les produits de l'achat et diminuer le stock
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

    // Étape 10: Vider le panier
    unset($_SESSION['panier']);
    
    // Mettre à jour la session avec le nouveau solde
    $_SESSION['solde'] = $nouveau_solde;

    $conn->commit();

    // Étape 11: Rediriger vers la confirmation
    header("Location: ../Views/confirmation_commande.php?id=" . $id_achat . "&ref=" . $reference);
    exit();

} catch (Exception $e) {
    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }
    
    $message = addslashes($e->getMessage());
    echo "<script>alert('Erreur : $message'); window.location.href = '../Views/panier.php';</script>";
    exit();
}

// Fonctions utilitaires

function calculerTotalPanier($conn) {
    $total = 0;
    foreach ($_SESSION['panier'] as $produit_id => $quantite) {
        $stmt = $conn->prepare("SELECT prix_unitaire FROM produits WHERE id = ?");
        $stmt->execute([$produit_id]);
        $produit = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($produit) {
            $total += $produit['prix_unitaire'] * $quantite;
        }
    }
    return $total;
}

function simulerPaiement() {
    // 85% de chance de succès
    return rand(1, 100) <= 85;
}

function generateTransactionReference() {
    return 'PAY-' . date('YmdHis') . '-' . strtoupper(substr(md5(uniqid()), 0, 8));
}
?>