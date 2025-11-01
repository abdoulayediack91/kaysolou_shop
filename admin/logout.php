<?php
session_start();
session_destroy();
?>

<!doctype html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>Déconnecté</title>
	<link rel="stylesheet" href="admin.css">
</head>
<body class="admin-wrap">
	<main class="admin-card">
		<h1>Vous êtes déconnecté</h1>
		<p>La session administrateur a été fermée.</p>
		<div class="admin-actions">
			<a href="index.php" class="btn">Retour connexion</a>
			<a href="../index.php" class="btn-outline">Aller vers la boutique</a>
		</div>
	</main>
</body>
</html>
