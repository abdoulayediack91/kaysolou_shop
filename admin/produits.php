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
    <title>Admin - Produits</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body class="admin-wrap">
    <header class="admin-header">
        <div class="logo"><a href="../index.php"><img src="../image/logo.png" alt="Kaysolou"></a></div>
        <nav class="admin-nav">
            <a href="index.php">Dashboard</a>
            <a href="produits.php" class="active">Produits</a>
            <a href="commandes.php">Commandes</a>
            <a href="newsletter.php">Newsletter</a>
            <a href="logout.php" class="btn-outline">Se déconnecter</a>
        </nav>
    </header>

    <main class="admin-card">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
            <h1 style="margin:0">Produits</h1>
            <div style="display:flex;align-items:center;gap:8px">
                <input id="search" type="text" placeholder="Rechercher un produit..." style="padding:8px;border-radius:6px;border:1px solid #dfe7f2">
                <a href="ajouter_produit.php" class="btn">Ajouter un produit</a>
            </div>
        </div>

        <?php $result = mysqli_query($conn, "SELECT * FROM produits ORDER BY id DESC"); ?>

        <table class="admin-table" id="products-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Réf.</th>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Créé le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?=htmlspecialchars($row['id'])?></td>
                    <td><?=htmlspecialchars($row['reference'] ?? '')?></td>
                    <td><?=htmlspecialchars($row['nom'])?></td>
                    <td><?=number_format(floatval($row['prix']), 0, ',', ' ')?> CFA</td>
                    <td><?=htmlspecialchars($row['stock'])?></td>
                    <td><?=htmlspecialchars($row['cree_le'])?></td>
                    <td>
                        <a href="modifier_produit.php?id=<?=urlencode($row['id'])?>">Modifier</a>
                        &nbsp;|&nbsp;
                        <a href="supprimer_produit.php?id=<?=urlencode($row['id'])?>" onclick="return confirm('Supprimer ce produit ?');" style="color:#d9534f">Supprimer</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </main>

    <script>
        // Filtre client-simple pour la table des produits
        document.getElementById('search').addEventListener('input', function(e){
            const q = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#products-table tbody tr');
            rows.forEach(r => {
                const text = r.textContent.toLowerCase();
                r.style.display = text.indexOf(q) === -1 ? 'none' : '';
            });
        });
    </script>
</body>
</html>
