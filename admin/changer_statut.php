<?php
session_start();
include '../config.php';
if(!isset($_SESSION['admin'])) { header('Location: index.php'); exit; }

$message = '';
if(isset($_GET['id']) && isset($_GET['statut'])){
        $id = intval($_GET['id']);
        $statut = $_GET['statut'];
        $sql = "UPDATE commandes SET statut = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
                mysqli_stmt_bind_param($stmt, "si", $statut, $id);
                if (mysqli_stmt_execute($stmt)) {
                        $message = "Statut de la commande #{$id} mis à jour en '{$statut}'.";
                } else {
                        $message = "Erreur lors de la mise à jour : " . mysqli_stmt_error($stmt);
                }
                mysqli_stmt_close($stmt);
        } else {
                $message = "Erreur préparation requête : " . mysqli_error($conn);
        }
} else {
        $message = 'Paramètres manquants pour la mise à jour.';
}
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Modifier statut</title>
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
        <h1>Modifier le statut</h1>
        <p><?=htmlspecialchars($message)?></p>
        <div class="admin-actions">
            <a href="commandes.php" class="btn">Retour aux commandes</a>
        </div>
    </main>
</body>
</html>
