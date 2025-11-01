<?php
session_start();
include '../config.php';
if(!isset($_SESSION['admin'])) { header('Location: index.php'); exit; }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die('ID de commande invalide.');
}

$stmt = mysqli_prepare($conn, "SELECT * FROM commandes WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$order) {
    die('Commande introuvable.');
}

// Récupérer les items
$stmt2 = mysqli_prepare($conn, "SELECT ci.*, p.nom AS produit_nom, p.prix AS produit_prix FROM commande_items ci LEFT JOIN produits p ON p.id = ci.produit_id WHERE ci.commande_id = ?");
mysqli_stmt_bind_param($stmt2, 'i', $id);
mysqli_stmt_execute($stmt2);
$res2 = mysqli_stmt_get_result($stmt2);
$items = [];
while($r = mysqli_fetch_assoc($res2)) $items[] = $r;
mysqli_stmt_close($stmt2);

?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Détails commande #<?=htmlspecialchars($order['id'])?></title>
  <link rel="stylesheet" href="admin.css">
</head>
<body class="admin-wrap">
  <header class="admin-header">
    <div class="logo"><a href="../index.php"><img src="../image/logo.png" alt="Kaysolou"></a></div>
    <nav class="admin-nav">
      <a href="index.php">Dashboard</a>
      <a href="produits.php">Produits</a>
      <a href="commandes.php" class="active">Commandes</a>
      <a href="newsletter.php">Newsletter</a>
      <a href="logout.php" class="btn-outline">Se déconnecter</a>
    </nav>
  </header>

  <main class="admin-card">
    <h1>Détails commande #<?=htmlspecialchars($order['id'])?></h1>
    <p><strong>Client :</strong> <?=htmlspecialchars($order['client_nom'])?></p>
    <p><strong>Email :</strong> <?=htmlspecialchars($order['email']) ?: '<em>—</em>'?></p>
    <p><strong>Adresse :</strong> <?=nl2br(htmlspecialchars($order['adresse']))?></p>
    <p><strong>Statut :</strong> <span class="status-badge <?=($order['statut']==='validee' ? 'status-validee' : ($order['statut']==='livree' ? 'status-livree' : 'status-en_attente'))?>"><?=htmlspecialchars($order['statut'])?></span></p>
    <p><strong>Date :</strong> <?=htmlspecialchars($order['cree_le'])?></p>

    <h2>Articles</h2>
    <?php if (empty($items)): ?>
      <p>Aucun article trouvé pour cette commande.</p>
    <?php else: ?>
      <table class="admin-table">
        <thead>
          <tr><th>#</th><th>Produit</th><th>Quantité</th><th>Prix unitaire</th><th>Sous-total</th></tr>
        </thead>
        <tbody>
        <?php $sum = 0; foreach($items as $i => $it): $qty = intval($it['quantite']); $price = floatval($it['prix_unitaire']); $subtotal = $qty * $price; $sum += $subtotal; ?>
          <tr>
            <td><?=($i+1)?></td>
            <td>
              <?php
                $imgPath = $it['image'] ?? '';
                if ($imgPath) {
                  // Resolve URL and server file path
                  if (preg_match('#^(https?://)#', $imgPath)) {
                    $imgUrl = $imgPath;
                    $fileExists = true; // assume remote URL exists
                  } else {
                    // local path: normalize and build URL and server path
                    $rel = ltrim($imgPath, '/');
                    $imgUrl = '../' . $rel; // URL used in <img>
                    $serverPath = realpath(__DIR__ . '/../' . $rel);
                    $fileExists = $serverPath && file_exists($serverPath);
                  }

                  if ($fileExists) {
                    echo '<img src="' . htmlspecialchars($imgUrl) . '" alt="" style="height:64px;object-fit:cover;margin-right:8px;border-radius:6px;vertical-align:middle">';
                  } else {
                    // image absent — show placeholder and the stored path for debugging
                    echo '<div style="display:inline-block;width:64px;height:64px;background:#f0f2f7;color:#667085;border-radius:6px;line-height:64px;text-align:center;margin-right:8px;font-size:12px">?</div>';
                    echo '<div style="display:inline-block;color:#9ca3af;font-size:12px;margin-right:8px">'.htmlspecialchars($imgPath).'</div>';
                  }
                }
              ?>
              <?=htmlspecialchars($it['nom_produit'] ?: $it['produit_nom'] ?: 'Article')?></td>
            <td><?=htmlspecialchars($qty)?></td>
            <td><?=number_format($price, 0, ',', ' ')?> CFA</td>
            <td><?=number_format($subtotal, 0, ',', ' ')?> CFA</td>
          </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="4" style="text-align:right;font-weight:700">Total</td>
            <td><?=number_format($sum, 0, ',', ' ')?> CFA</td>
          </tr>
        </tfoot>
      </table>
    <?php endif; ?>

    <div class="admin-actions" style="margin-top:12px">
      <a href="commandes.php" class="btn">Retour aux commandes</a>
      <a href="changer_statut.php?id=<?=urlencode($order['id'])?>&statut=validee" class="btn btn-validate">Valider</a>
      <a href="changer_statut.php?id=<?=urlencode($order['id'])?>&statut=livree" class="btn btn-delivered">Marquer comme livrée</a>
    </div>
  </main>
</body>
</html>
