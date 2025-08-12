<?php
session_start();
function is_logged_in() {
    return isset($_SESSION['user_id']);
}
function is_admin() {
    require_once 'db.php';
    global $pdo;
    if (!is_logged_in()) return false;
    $stmt = $pdo->prepare("SELECT is_admin FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $row = $stmt->fetch();
    return !empty($row) && $row['is_admin'] == 1;
}
?>