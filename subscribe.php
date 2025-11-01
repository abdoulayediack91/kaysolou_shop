<?php
// Endpoint pour l'inscription à la newsletter
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';

$email = null;
// Support both form-encoded and JSON
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['email'])) $email = trim($_POST['email']);
    else {
        $raw = file_get_contents('php://input');
        $json = json_decode($raw, true);
        if ($json && isset($json['email'])) $email = trim($json['email']);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Veuillez fournir une adresse e‑mail valide.']);
    exit;
}

// Ensure table exists (safe guard)
$check = mysqli_query($conn, "SHOW TABLES LIKE 'newsletter'");
if (!$check || mysqli_num_rows($check) === 0) {
    // try to create table as in SQL schema
    $sql = "CREATE TABLE IF NOT EXISTS `newsletter` (
      `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
      `email` VARCHAR(255) NOT NULL,
      `nom` VARCHAR(255) DEFAULT NULL,
      `inscrit_le` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      UNIQUE KEY `uq_news_email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    @mysqli_query($conn, $sql);
}

// Check if already subscribed
$stmt = mysqli_prepare($conn, "SELECT id FROM newsletter WHERE email = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
if ($res && mysqli_num_rows($res) > 0) {
    echo json_encode(['success' => true, 'message' => 'Cette adresse est déjà inscrite à la newsletter.']);
    exit;
}

// Insert
$stmt = mysqli_prepare($conn, "INSERT INTO newsletter (email) VALUES (?)");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur serveur (préparation).']);
    exit;
}
mysqli_stmt_bind_param($stmt, 's', $email);
if (!mysqli_stmt_execute($stmt)) {
    // handle duplicate key gracefully
    $errno = mysqli_errno($conn);
    if ($errno == 1062) {
        echo json_encode(['success' => true, 'message' => 'Cette adresse est déjà inscrite à la newsletter.']);
        exit;
    }
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Impossible d\'enregistrer l\'adresse.']);
    exit;
}

echo json_encode(['success' => true, 'message' => 'Merci — votre adresse a bien été ajoutée à la newsletter !']);
// Try to send admin alert via PHPMailer if configured
$mail_sent = false;
// If user created mail_settings.php and PHPMailer is installed via Composer, try to send
if (file_exists(__DIR__ . '/mail_settings.php')) {
    require_once __DIR__ . '/mail_settings.php';
    // attempt to load composer's autoload
    if (file_exists(__DIR__ . '/vendor/autoload.php')) {
        require_once __DIR__ . '/vendor/autoload.php';
    }
    if (class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
        try {
            $mail = new PHPMailer\\PHPMailer\\PHPMailer(true);
            // use SMTP
            $mail->isSMTP();
            $mail->Host = $mail_host;
            $mail->SMTPAuth = true;
            $mail->Username = $mail_username;
            $mail->Password = $mail_password;
            if (!empty($mail_encryption)) {
                $mail->SMTPSecure = $mail_encryption;
            }
            $mail->Port = $mail_port;

            $mail->setFrom($mail_from, $mail_from_name);
            $mail->addAddress($mail_to_alert);

            $mail->Subject = "Nouvel abonné newsletter: {$email}";
            $body = "Nouvel abonné: {$email}\nInscrit le: " . date('Y-m-d H:i:s');
            $mail->Body = $body;
            $mail_sent = $mail->send();
        } catch (Exception $e) {
            // ignore, we'll return success but mail_sent will be false
            $mail_sent = false;
        }
    }
}

echo json_encode(['success' => true, 'message' => 'Merci — votre adresse a bien été ajoutée à la newsletter !', 'mail_alert_sent' => (bool)$mail_sent]);
exit;

?>
