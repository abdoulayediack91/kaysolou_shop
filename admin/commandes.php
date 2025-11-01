<?php
session_start();
include '../config.php';
if(!isset($_SESSION['admin'])) { header('Location: index.php'); exit; }
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin - Commandes</title>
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
        <h1>Commandes</h1>

        <?php $result = mysqli_query($conn, "SELECT * FROM commandes ORDER BY cree_le DESC"); ?>

        <table class="admin-table">
            <thead>
                <tr><th>ID</th><th>Client</th><th>Email</th><th>Adresse</th><th>Total</th><th>Statut</th><th>Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <?php
                    $statClass = 'status-en_attente';
                    if ($row['statut'] === 'validee') $statClass = 'status-validee';
                    if ($row['statut'] === 'livree') $statClass = 'status-livree';
                ?>
                <tr>
                    <td><?=htmlspecialchars($row['id'])?></td>
                    <td><?=htmlspecialchars($row['client_nom'])?></td>
                    <td><?=htmlspecialchars($row['email'])?></td>
                    <td><?=htmlspecialchars($row['adresse'])?></td>
                    <td><?=htmlspecialchars($row['total'])?></td>
                                <td><span class="status-badge <?=$statClass?>"><?=htmlspecialchars($row['statut'])?></span></td>
                                <td><?=htmlspecialchars($row['cree_le'])?></td>
                                            <td>
                                                <a href="commande_details.php?id=<?=urlencode($row['id'])?>" class="btn btn-view">Voir</a>
                                                <span style="margin:0 6px; color:#94a3b8">|</span>
                                                <a href="changer_statut.php?id=<?=urlencode($row['id'])?>&statut=validee" class="btn btn-validate">Valider</a>
                                                <span style="margin:0 6px; color:#94a3b8">|</span>
                                                <a href="changer_statut.php?id=<?=urlencode($row['id'])?>&statut=livree" class="btn btn-delivered">Livrée</a>
                                            </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
