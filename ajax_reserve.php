<?php
require_once 'db.php';
require_once 'session.php';
header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Musisz być zalogowany!']);
    exit;
}

$resource_id = $_POST['resource_id'] ?? null;
$start = $_POST['start'] ?? null;
$duration = intval($_POST['duration'] ?? 30);
$user_id = $_SESSION['user_id'] ?? null;

if (!$resource_id || !$start || !$user_id || !ctype_digit($resource_id) || $duration < 1) {
    echo json_encode(['success' => false, 'message' => 'Brak danych.']);
    exit;
}

list($date, $time) = explode('T', $start);
$time = substr($time, 0, 5) . ':00';
$start_dt = "$date $time";
$end_dt = date('Y-m-d H:i:s', strtotime($start_dt . " +$duration minutes"));

//limit do konca dnia
$limit_dt = "$date 20:00:00";
if ($end_dt > $limit_dt) {
    echo json_encode(['success' => false, 'message' => 'Nie można zarezerwować na tak długi czas, bo wykracza poza dzień (20:00).']);
    exit;
}

if (strtotime($start_dt) < time()) {
    echo json_encode(['success' => false, 'message' => 'Nie można rezerwować terminu w przeszłości!']);
    exit;
}

$stmt = $pdo->prepare("SELECT date, time, duration FROM bookings WHERE resource_id=?");
$stmt->execute([$resource_id]);
foreach ($stmt as $row) {
    $existing_start_dt = $row['date'] . ' ' . $row['time'];
    $existing_end_dt = date('Y-m-d H:i:s', strtotime($existing_start_dt . ' +' . intval($row['duration'] ?? 30) . ' minutes'));

    if ($start_dt < $existing_end_dt && $end_dt > $existing_start_dt) {
        echo json_encode(['success' => false, 'message' => 'Ten termin jest już zajęty!']);
        exit;
    }
}

try {
    $stmt = $pdo->prepare("INSERT INTO bookings (user_id, resource_id, date, time, duration) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $resource_id, $date, $time, $duration]);
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Błąd rezerwacji!']);
}