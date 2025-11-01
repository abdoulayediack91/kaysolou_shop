<?php
// Configuration de la base de données.
// Le code tente d'abord de charger les variables d'environnement depuis un fichier `.env`
// (facultatif) puis lit les variables d'environnement système. Si aucune valeur
// n'est définie, il utilise les valeurs par défaut locales.

// Charger un fichier .env simple si présent (clé=valeur, commentaire #)
$dotenv = __DIR__ . '/.env';
if (file_exists($dotenv)) {
    $lines = file($dotenv, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($k, $v) = explode('=', $line, 2);
            $k = trim($k);
            $v = trim($v);
            if (getenv($k) === false) putenv("$k=$v");
        }
    }
}

// Lire les variables d'environnement avec fallback
$host = getenv('DB_HOST') !== false ? getenv('DB_HOST') : 'localhost';
$user = getenv('DB_USER') !== false ? getenv('DB_USER') : 'root';
$pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$dbname = getenv('DB_NAME') !== false ? getenv('DB_NAME') : 'kaysolou_shop';

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}
?>
