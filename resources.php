<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zasoby</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include 'navbar.php'; ?>
    <?php
    require_once 'db.php';
    require_once 'session.php';

    if (!is_logged_in() || !is_admin()) {
        echo "<div style='margin:2em; color:red; font-weight:bold;'>Tylko administrator ma dostęp do tej strony.</div>";
        exit();
    }

    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $stmt = $pdo->prepare("DELETE FROM resources WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: resources.php");
        exit();
    }

    if (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $stmt = $pdo->prepare("UPDATE resources SET name = ? WHERE id = ?");
        $stmt->execute([$name, $id]);
        header("Location: resources.php");
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['add'])) {
            $name = $_POST['name'];
            $stmt = $pdo->prepare("INSERT INTO resources (name) VALUES (?)");
            $stmt->execute([$name]);
        }
    }

    $resources = $pdo->query("SELECT * FROM resources")->fetchAll();

    $edit_resource = null;
    if (isset($_GET['edit_id'])) {
        $edit_id = $_GET['edit_id'];
        $stmt = $pdo->prepare("SELECT * FROM resources WHERE id = ?");
        $stmt->execute([$edit_id]);
        $edit_resource = $stmt->fetch();
    }
    ?>
    <h2>Zasoby</h2>
    <div class="resource-form">
    <form method="post">
        <input name="name" required placeholder="Nazwa zasobu" />
        <button name="add" type="submit">Dodaj zasób</button>
    </form>
    </div>

    <?php if ($edit_resource): ?>
        <div class="resource-form">
        <h3>Edytuj zasób</h3>
        <form method="post">
            <input type="hidden" name="id" value="<?= $edit_resource['id'] ?>">
            <input name="name" required value="<?= htmlspecialchars($edit_resource['name']) ?>" />
            <button name="edit" type="submit">Zapisz zmiany</button>
            <a href="resources.php" class="button" style="background:#ccc;color:#333;">Anuluj</a>
        </form>
        </div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Nazwa zasobu</th>
                <th style="width: 180px;">Akcje</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resources as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['name']); ?></td>
                    <td>
                        <a class="button" href="resources.php?edit_id=<?= $r['id'] ?>">Edytuj</a>
                        <a class="button" href="resources.php?delete=<?= $r['id'] ?>" onclick="return confirm('Czy na pewno usunąć ten zasób?');" style="background:var(--error-bg);color:var(--error-color);">Usuń</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>