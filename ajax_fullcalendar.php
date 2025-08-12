<?php
require_once 'db.php';
require_once 'session.php';
header('Content-Type: application/json');

function dynamicColor($resource_id) {
    $offset = 210;
    $hue = ($resource_id * 137 + $offset) % 360;
    return "hsl($hue,70%,60%)";
}

$resource_id = $_GET['resource_id'] ?? null;
$current_user_id = $_SESSION['user_id'] ?? null;

$is_admin = false;
if (!empty($current_user_id)) {
    $stmt = $pdo->prepare("SELECT is_admin FROM users WHERE id = ?");
    $stmt->execute([$current_user_id]);
    $row = $stmt->fetch();
    $is_admin = !empty($row) && $row['is_admin'] == 1;
}

if ($resource_id === "all") {
    try {
        $stmt = $pdo->query("SELECT b.id, b.user_id, b.date, b.time, b.duration, b.resource_id, r.name as resource_name, u.username, u.email
            FROM bookings b
            JOIN resources r ON b.resource_id = r.id
            JOIN users u ON b.user_id = u.id");
        $events = [];
        foreach ($stmt as $row) {
            $start = $row['date'] . 'T' . substr($row['time'], 0, 5);
            $dur = intval($row['duration'] ?? 30);
            $owner_info = $is_admin ? " | Dodane przez: " . htmlspecialchars($row['username'] ?? $row['email']) : "";
            $is_own = ($current_user_id && $row['user_id'] == $current_user_id);
            $color = dynamicColor($row['resource_id']);
            $events[] = [
                'id' => $row['id'],
                'title' => 'Zajęte: ' . $row['resource_name'] . $owner_info,
                'start' => $start,
                'end' => date('Y-m-d\TH:i', strtotime($start . " +$dur minutes")),
                'color' => $color,
                'user_id' => $row['user_id'],
                'duration' => $dur,
                'resource_id' => $row['resource_id'],
                'allDay' => false,
                'owner' => $row['username'] ?? $row['email'],
                'editable' => $is_own,
                'is_own' => $is_own,
            ];
        }
        echo json_encode($events);
    } catch (PDOException $e) {
        echo json_encode([]);
    }
    exit;
}

if (!ctype_digit($resource_id)) {
    echo json_encode([]);
    exit;
}


try {
    $stmt = $pdo->prepare("SELECT b.id, b.user_id, b.date, b.time, b.duration, u.username, u.email
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        WHERE b.resource_id=?");
    $stmt->execute([$resource_id]);
    $events = [];
    foreach ($stmt as $row) {
        $start = $row['date'] . 'T' . substr($row['time'], 0, 5);
        $dur = intval($row['duration'] ?? 30);
        $owner_info = $is_admin ? " | Dodane przez: " . htmlspecialchars($row['username'] ?? $row['email']) : "";
        $is_own = ($current_user_id && $row['user_id'] == $current_user_id);
        $color = $is_own ? '#33b864' : '#4b317a'; 
        $events[] = [
            'id' => $row['id'],
            'title' => 'Zajęte' . $owner_info,
            'start' => $start,
            'end' => date('Y-m-d\TH:i', strtotime($start . " +$dur minutes")),
            'color' => $color,
            'user_id' => $row['user_id'],
            'duration' => $dur,
            'resource_id' => $resource_id,
            'allDay' => false,
            'owner' => $row['username'] ?? $row['email'],
            'editable' => $is_own,
            'is_own' => $is_own,
        ];
    }
    echo json_encode($events);
} catch (PDOException $e) {
    echo json_encode([]);
}