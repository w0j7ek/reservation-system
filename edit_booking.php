<!DOCTYPE html>
<html lang="pl">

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


    if (isset($_POST['delete'])) {
        $id = $_POST['id'];
        if (is_admin()) {
            $stmt = $pdo->prepare("DELETE FROM bookings WHERE id=?");
            $stmt->execute([$id]);
        } else {
            $stmt = $pdo->prepare("DELETE FROM bookings WHERE id=? AND user_id=?");
            $stmt->execute([$id, $_SESSION['user_id']]);
        }
    }


    if (isset($_POST['edit_duration'])) {
        $id = $_POST['id'];
        $new_duration = (int) $_POST['new_duration'];
        if ($new_duration > 0) {
            if (is_admin()) {
                $stmt = $pdo->prepare("UPDATE bookings SET duration=? WHERE id=?");
                $stmt->execute([$new_duration, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE bookings SET duration=? WHERE id=? AND user_id=?");
                $stmt->execute([$new_duration, $id, $_SESSION['user_id']]);
            }
        }
        header("Location: edit_booking.php");
        exit();
    }


    if (is_admin()) {
        $bookings = $pdo->query("SELECT b.*, u.username FROM bookings b LEFT JOIN users u ON b.user_id = u.id")->fetchAll();
    } else {
        $stmt = $pdo->prepare("SELECT b.*, u.username FROM bookings b LEFT JOIN users u ON b.user_id = u.id WHERE b.user_id=?");
        $stmt->execute([$_SESSION['user_id']]);
        $bookings = $stmt->fetchAll();
    }


    $edit_booking = null;
    if (isset($_GET['edit_id'])) {
        $edit_id = $_GET['edit_id'];
        if (is_admin()) {
            $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id=?");
            $stmt->execute([$edit_id]);
        } else {
            $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id=? AND user_id=?");
            $stmt->execute([$edit_id, $_SESSION['user_id']]);
        }
        $edit_booking = $stmt->fetch();
    }
    ?>
    <h2><?= is_admin() ? "Wszystkie rezerwacje" : "Moje rezerwacje" ?></h2>

    <?php if ($edit_booking): ?>
        <div class="resource-form">
        <h3>Edytuj czas trwania rezerwacji</h3>
        <form method="post">
            <input type="hidden" name="id" value="<?= $edit_booking['id'] ?>">
            <label>Data: <?= htmlspecialchars($edit_booking['date']) ?></label><br>
            <label>Godzina: <?= htmlspecialchars(substr($edit_booking['time'], 0, 5)) ?></label><br>
            <label>Długość (minuty):</label>
            <input type="number" name="new_duration" min="1" value="<?= htmlspecialchars($edit_booking['duration']) ?>" required />
            <button name="edit_duration" type="submit">Zapisz zmiany</button>
            <a href="edit_booking.php" class="button" >Anuluj</a>
        </form>
        </div>
        <hr>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <?php if (is_admin()): ?>
                    <th>Użytkownik</th>
                <?php endif; ?>
                <th>Data</th>
                <th>Godzina</th>
                <th>Długość</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $b): ?>
                <tr>
                    <?php if (is_admin()): ?>
                        <td><?= htmlspecialchars($b['username'] ?? '') ?></td>
                    <?php endif; ?>
                    <td><?= htmlspecialchars($b['date']) ?></td>
                    <td><?= htmlspecialchars(substr($b['time'], 0, 5)) ?></td>
                    <td><?= htmlspecialchars($b['duration']) ?> min</td>
                    <td>
                        <a class="button" href="edit_booking.php?edit_id=<?= $b['id'] ?>">Edytuj</a>
                        <form method="post" class="table-edit-form" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $b['id'] ?>" />
                            <button name="delete" type="submit">Anuluj</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>