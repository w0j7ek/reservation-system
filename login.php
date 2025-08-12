<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logowanie</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include 'navbar.php'; ?>
    <?php
    require_once 'db.php';
    require_once 'session.php';
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $stmt = $pdo->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header("Location: index.php");
            exit();
        } else {
            echo "Nieprawidłowy login lub hasło!";
        }
    }
    ?>
    <form method="post">
        <input name="username" required placeholder="Login" />
        <input name="password" type="password" required placeholder="Hasło" />
        <button type="submit">Zaloguj się</button>
    </form>
    <p><a href="forgot_password.php">Zapomniałeś hasła?</a></p>
</body>
</html>