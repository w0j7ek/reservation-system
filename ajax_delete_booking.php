<?php
require_once 'db.php';
require_once 'session.php';
header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Musisz być zalogowany!']);
    exit;
}

$booking_id = $_POST['booking_id'] ?? null;
$user_id = $_SESSION['user_id'] ?? null;


if (!$booking_id || !$user_id || !ctype_digit($booking_id)) {
    echo json_encode(['success' => false, 'message' => 'Brak danych.']);
    exit;
}

if (is_admin()) {
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id=?");
    $success = $stmt->execute([$booking_id]);
} else {
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id=? AND user_id=?");
    $success = $stmt->execute([$booking_id, $user_id]);
}

if ($success) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Błąd usuwania!']);
}
?>