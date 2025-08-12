<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resetowanie hasła</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
require_once 'db.php';
if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $stmt = $pdo->prepare("SELECT user_id, expires_at FROM password_resets WHERE token = ?");
    $stmt->execute([$token]);
    $reset = $stmt->fetch();
    if ($reset && strtotime($reset['expires_at']) > time()) {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $new_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")
                ->execute([$new_password, $reset['user_id']]);
            $pdo->prepare("DELETE FROM password_resets WHERE token = ?")
                ->execute([$token]);
            echo "Hasło zostało zmienione! <a href='login.php'>Zaloguj się</a>";
        } else {
            ?>
            <!DOCTYPE html>
            <html lang="pl">
            <head>
                <meta charset="UTF-8">
                <title>Ustaw nowe hasło</title>
                <link rel="stylesheet" href="style.css">
            </head>
            <body>
                <form method="post">
                    <input name="password" type="password" required placeholder="Nowe hasło" />
                    <button type="submit">Ustaw nowe hasło</button>
                </form>
            </body>
            </html>
            <?php
        }
    } else {
        echo "Link wygasł lub jest nieprawidłowy.";
    }
} else {
    echo "Brak tokena!";
}
?>
</body>
</html>