<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalendarz rezerwacji</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="calendar_style.css">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
</head>

<body>
    <?php include 'navbar.php'; ?>
    <?php
    require_once 'db.php';
    session_start();
    $resources = $pdo->query("SELECT * FROM resources")->fetchAll();
    $is_admin = false;
    if (!empty($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("SELECT is_admin FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $row = $stmt->fetch();
        $is_admin = !empty($row) && $row['is_admin'] == 1;
    }
    ?>
    <h2>Kalendarz rezerwacji</h2>
    <div class="booking-controls">
        <label for="resourceSelect">Wybierz zasób:</label>
        <select id="resourceSelect">
            <option value="all">Wszystkie zasoby</option>
            <?php foreach ($resources as $r): ?>
                <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <label for="durationInput">Długość rezerwacji:</label>
        <input type="number" id="durationInput" min="1" max="1440" value="30" placeholder="Czas w minutach" />
        <span class="booking-unit">minut</span>
    </div>

    <div id="calendar" style="max-width:1200px;margin:30px auto;"></div>
    <div id="loader"
        style="display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:#fff;padding:16px;border-radius:8px;box-shadow:0 0 10px #aaa;z-index:9999;">
        Ładuję...
    </div>
    <script>
        window.CURRENT_USER_ID = <?= json_encode($_SESSION['user_id'] ?? null) ?>;
        window.IS_ADMIN = <?= json_encode($is_admin) ?>;
    </script>
    <script src="calendar.js"></script>
</body>

</html>