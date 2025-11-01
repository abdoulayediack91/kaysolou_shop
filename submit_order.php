<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!$data) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Données JSON manquantes ou invalides']);
    exit;
}

$name = isset($data['name']) ? trim($data['name']) : '';
$phone = isset($data['phone']) ? trim($data['phone']) : '';
$address = isset($data['address']) ? trim($data['address']) : '';
$cart = isset($data['cart']) && is_array($data['cart']) ? $data['cart'] : [];

if ($name === '' || $phone === '' || $address === '' || count($cart) === 0) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Tous les champs requis ne sont pas fournis ou le panier est vide']);
    exit;
}

// Calcul du total
$total = 0.0;
foreach ($cart as $item) {
    $price = isset($item['price']) ? floatval($item['price']) : 0.0;
    $qty = isset($item['quantity']) ? intval($item['quantity']) : intval($item['qty'] ?? 0);
    $total += $price * max(0, $qty);
}

// On sauvegarde la commande et les items dans une transaction
mysqli_begin_transaction($conn);
try {
    $adresse_full = $address . ' | Tel: ' . $phone;
    $email_empty = null;

    $stmt = mysqli_prepare($conn, "INSERT INTO commandes (client_nom, email, adresse, total) VALUES (?, ?, ?, ?)");
    if (!$stmt) throw new Exception('Préparation commande échouée: ' . mysqli_error($conn));
    mysqli_stmt_bind_param($stmt, 'sssd', $name, $email_empty, $adresse_full, $total);
    if (!mysqli_stmt_execute($stmt)) throw new Exception('Insertion commande échouée: ' . mysqli_stmt_error($stmt));
    $commande_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    // Ensure 'image' column exists in commande_items (adds it automatically if missing)
    $colRes = mysqli_query($conn, "SHOW COLUMNS FROM commande_items LIKE 'image'");
    if (!$colRes) throw new Exception('Impossible de vérifier les colonnes de commande_items: ' . mysqli_error($conn));
    if (mysqli_num_rows($colRes) === 0) {
        $alter = mysqli_query($conn, "ALTER TABLE commande_items ADD COLUMN image VARCHAR(255) DEFAULT NULL");
        if (!$alter) throw new Exception('Impossible d\'ajouter la colonne image: ' . mysqli_error($conn));
    }

    // Préparer l'insertion des items (inclus image)
    $stmtItem = mysqli_prepare($conn, "INSERT INTO commande_items (commande_id, produit_id, nom_produit, quantite, prix_unitaire, image) VALUES (?, NULL, ?, ?, ?, ?)");
    if (!$stmtItem) throw new Exception('Préparation items échouée: ' . mysqli_error($conn));
    foreach ($cart as $item) {
        $nom = isset($item['name']) ? substr($item['name'], 0, 255) : 'Article';
        $qty = isset($item['quantity']) ? intval($item['quantity']) : intval($item['qty'] ?? 1);
        $price = isset($item['price']) ? floatval($item['price']) : 0.0;
        $img = isset($item['image']) ? substr($item['image'], 0, 255) : null;
        mysqli_stmt_bind_param($stmtItem, 'isids', $commande_id, $nom, $qty, $price, $img);
        if (!mysqli_stmt_execute($stmtItem)) throw new Exception('Insertion item échouée: ' . mysqli_stmt_error($stmtItem));
    }
    mysqli_stmt_close($stmtItem);

    mysqli_commit($conn);
    // Préparer le message email récapitulatif
    $mail_to = 'abdoulayeibrahimadiack91@gmail.com';
    $subject = "Nouvelle commande #{$commande_id} - KAYSOLU";
    $lines = [];
    $lines[] = "Commande #: {$commande_id}";
    $lines[] = "Client: {$name}";
    $lines[] = "Téléphone: {$phone}";
    $lines[] = "Adresse: {$address}";
    $lines[] = "";
    $lines[] = "Articles:";
    foreach ($cart as $item) {
        $iname = isset($item['name']) ? $item['name'] : 'Article';
        $iqty = isset($item['quantity']) ? intval($item['quantity']) : intval($item['qty'] ?? 1);
        $iprice = isset($item['price']) ? number_format(floatval($item['price']), 2, '.', '') : '0.00';
        $lines[] = " - {$iqty} × {$iname} — {$iprice} CFA (unitaire)";
    }
    $lines[] = "";
    $lines[] = "Total: " . number_format($total, 2, '.', '') . " CFA";
    $body = implode("\n", $lines);

    // En-têtes basiques
    $headers = "From: KAYSOLU <no-reply@kaysolou.local>\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // Essayer d'envoyer l'email (retourne true/false)
    $mail_sent = false;
    try {
        $mail_sent = @mail($mail_to, $subject, $body, $headers);
    } catch (Exception $e) {
        $mail_sent = false;
    }

    echo json_encode([ 'success' => true, 'message' => 'Commande enregistrée', 'order_id' => $commande_id, 'mail_sent' => (bool)$mail_sent ]);
    exit;
} catch (Exception $ex) {
    mysqli_rollback($conn);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur serveur: ' . $ex->getMessage()]);
    exit;
}

?>
