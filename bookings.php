<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rezerwacje</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include 'navbar.php'; ?>
    <?php
    require_once 'db.php';
    require_once 'session.php';
    if (!is_logged_in()) {
        header("Location: login.php");
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $resource_id = $_POST['resource_id'];
        $date = $_POST['date'];
        $time = $_POST['time'];
        $duration = intval($_POST['duration']);

        $start_dt = "$date $time:00";
        $end_dt = date('Y-m-d H:i:s', strtotime($start_dt . " +$duration minutes"));
        $limit_dt = "$date 20:00:00";
        if (strtotime($start_dt) < time()) {
            echo "<div class='error'>Nie można rezerwować terminu w przeszłości!</div>";
        } elseif ($end_dt > $limit_dt) {
            echo "<div class='error'>Nie można zarezerwować na tak długi czas, bo wykracza poza dzień (20:00).</div>";
        } else {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE resource_id=? AND date=? AND time=?");
            $stmt->execute([$resource_id, $date, $time]);
            if ($stmt->fetchColumn() == 0) {
                $stmt = $pdo->prepare("INSERT INTO bookings (user_id, resource_id, date, time, duration) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$_SESSION['user_id'], $resource_id, $date, $time, $duration]);
                echo "<div class='success'>Rezerwacja utworzona!</div>";
            } else {
                echo "<div class='error'>Wybrany termin jest już zajęty!</div>";
            }
        }
    }

    $resources = $pdo->query("SELECT * FROM resources")->fetchAll();
    ?>
    <form method="post">
        <select name="resource_id">
            <?php foreach ($resources as $r): ?>
                <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="date" name="date" required />
        <input type="time" name="time" required />
        <input type="number" name="duration" required min="1" max="1440" value="30" placeholder="Czas w minutach" /> minut
        <button type="submit">Zarezerwuj</button>
    </form>
</body>

</html>