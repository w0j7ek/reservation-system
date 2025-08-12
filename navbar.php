<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('is_logged_in')) {
    require_once 'session.php';
}
require_once 'db.php';
?>
<nav>
    <a href="index.php">Strona główna</a>
    <?php if (is_logged_in()): ?>
        <a href="bookings.php">Rezerwuj zasób</a>
        <a href="calendar.php">Kalendarz</a>
        <?php if (is_admin()): ?>
            <a href="resources.php">Zarządzaj zasobami</a>
            <a href="edit_booking.php">Wszystkie rezerwacje</a>
        <?php else: ?>
            <a href="edit_booking.php">Moje rezerwacje</a>
        <?php endif; ?>
        <a href="logout.php">Wyloguj się</a>
    <?php else: ?>
        <a href="login.php">Zaloguj się</a>
        <a href="register.php">Zarejestruj się</a>
    <?php endif; ?>
</nav>