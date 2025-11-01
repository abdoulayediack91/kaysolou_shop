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
    <title>Admin - Newsletter</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body class="admin-wrap">
    <header class="admin-header">
        <div class="logo"><a href="../index.php"><img src="../image/logo.png" alt="Kaysolou"></a></div>
        <nav class="admin-nav">
            <a href="index.php">Dashboard</a>
            <a href="produits.php">Produits</a>
            <a href="commandes.php">Commandes</a>
            <a href="newsletter.php" class="active">Newsletter</a>
            <a href="logout.php" class="btn-outline">Se déconnecter</a>
        </nav>
    </header>

    <main class="admin-card">
        <h1>Abonnés Newsletter</h1>
        <?php $result = mysqli_query($conn, "SELECT * FROM newsletter ORDER BY inscrit_le DESC"); ?>

        <table class="admin-table">
            <thead>
                <tr><th>ID</th><th>Nom</th><th>Email</th><th>Date</th></tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?=htmlspecialchars($row['id'])?></td>
                    <td><?=htmlspecialchars($row['nom'])?></td>
                    <td><?=htmlspecialchars($row['email'])?></td>
                    <td><?=htmlspecialchars($row['inscrit_le'])?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
