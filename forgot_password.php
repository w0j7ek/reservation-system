<?php
require_once 'db.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user) {
        $token = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", time() + 3600); // ważny 1h
        $pdo->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)")
            ->execute([$user['id'], $token, $expires]);

        
        $reset_link = "http://localhost/reset_password.php?token=$token";

        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'XXXX';
        $mail->Password = 'XXXX';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('XXXX', 'Rezerwacje');
        $mail->addAddress($email);


        $mail->CharSet = 'UTF-8';
        $mail->Subject = 'Resetowanie hasła – Rezerwacje';

        $mail->isHTML(true);
        $mail->Body = "Kliknij w link, aby zresetować hasło: <a href=\"$reset_link\">Resetuj hasło</a><br><br>
        Jeśli nie działa, skopiuj ten adres do przeglądarki:<br>$reset_link";

        if ($mail->send()) {
            echo "Sprawdź skrzynkę e-mail!";
        } else {
            echo "Błąd wysyłania maila: " . $mail->ErrorInfo;
        }
    } else {
        echo "Nie znaleziono użytkownika z tym adresem e-mail.";
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Resetowanie hasła</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <form method="post">
        <input name="email" type="email" required placeholder="Twój e-mail" />
        <button type="submit">Resetuj hasło</button>
    </form>
</body>
</html>