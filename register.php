<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password_raw = $_POST['password'] ?? '';
    $password = password_hash($password_raw, PASSWORD_DEFAULT);
    $is_admin = 0;

    if (empty($username) || empty($email) || empty($password_raw)) {
        echo "Wszystkie pola są wymagane!";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO users (username, email, password, is_admin) VALUES (?, ?, ?, ?)"
        );
        if ($stmt->execute([$username, $email, $password, $is_admin])) {
            header("Location: login.php");
            exit();
        } else {
            $errorInfo = $stmt->errorInfo();
            echo "Błąd rejestracji: " . $errorInfo[2];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Rejestracja</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <form method="post">
        <input name="username" required placeholder="Login" />
        <input name="email" type="email" required placeholder="E-mail" />
        <input name="password" type="password" required placeholder="Hasło" />
        <button type="submit">Zarejestruj się</button>
    </form>
</body>
</html>