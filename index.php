<?php
require_once 'session.php';
?>

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <title>Panel rezerwacji zasobów</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
   <?php include 'navbar.php'; ?>
    <div class="container">
        <?php if (is_logged_in()): ?>
            <p>Wybierz jedną z dostępnych opcji powyżej.</p>
        <?php else: ?>
            <p>Musisz się <a href="login.php">zalogować</a> lub <a href="register.php">zarejestrować</a>, aby skorzystać z
                aplikacji.</p>
        <?php endif; ?>
    </div>
</body>

</html>