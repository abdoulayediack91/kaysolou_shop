<?php
session_start();
include '../config.php';

// Vérification login admin simple (mot de passe)
if (!isset($_SESSION['admin'])) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if ($_POST['password'] === 'admin123') {
                        $_SESSION['admin'] = true;
                        header('Location: index.php'); exit;
                } else {
                        echo "Mot de passe incorrect.";
                        exit;
                }
        } else {
                // Formulaire de connexion stylisé
                ?>
                <!doctype html>
                <html lang="fr">
                <head>
                        <meta charset="utf-8">
                        <meta name="viewport" content="width=device-width,initial-scale=1">
                        <title>Admin - Connexion</title>
                        <link rel="stylesheet" href="admin.css">
                </head>
                <body class="admin-wrap">
                    <div class="login-box admin-card">
                        <h2 style="margin-top:0">Connexion Admin</h2>
                        <form method="POST">
                                <input type="password" name="password" placeholder="Mot de passe" required>
                                <button type="submit" class="btn">Se connecter</button>
                        </form>
                        <div class="footer-note">Utilisez le mot de passe administrateur.</div>
                    </div>
                </body>
                </html>
                <?php
                exit;
        }
}
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tableau de bord Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body class="admin-wrap">
    <header class="admin-header">
        <div class="logo"><a href="../index.php"><img src="../image/logo.png" alt="Kaysolou"></a></div>
        <nav class="admin-nav">
            <a href="index.php" class="active">Dashboard</a>
            <a href="produits.php">Produits</a>
            <a href="commandes.php">Commandes</a>
            <a href="newsletter.php">Newsletter</a>
            <a href="logout.php" class="btn-outline">Se déconnecter</a>
        </nav>
    </header>

    <main class="admin-card">
        <h1>Tableau de bord</h1>
        <p>Bienvenue dans l'espace d'administration. Utilisez les liens ci-dessus pour gérer le site.</p>
        <div class="admin-actions">
            <a href="produits.php" class="btn">Gérer les produits</a>
            <a href="commandes.php" class="btn">Gérer les commandes</a>
            <a href="newsletter.php" class="btn">Abonnés newsletter</a>
        </div>
    </main>

</body>
</html>
