<?php
$cookieName = 'user_name';

// Видалення cookie
if (isset($_POST['delete_cookie'])) {
    setcookie($cookieName, '', time() - 3600, '/');
    header('Location: index.php');
    exit;
}

// Збереження cookie на 7 днів
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name = trim($_POST['name']);
    if ($name !== '') {
        setcookie($cookieName, $name, time() + 7 * 24 * 60 * 60, '/');
        header('Location: index.php');
        exit;
    }
}

$savedName = $_COOKIE[$cookieName] ?? '';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 1 — $_COOKIE</title>
</head>
<body>
    <h2>1. Робота з $_COOKIE</h2>
    <?php if ($savedName !== ''): ?>
        <p><strong>Вітаємо, <?= htmlspecialchars($savedName, ENT_QUOTES, 'UTF-8') ?>!</strong> (Ім'я збережено в cookie на 7 днів.)</p>
        <form method="post">
            <button type="submit" name="delete_cookie" value="1">Видалити cookie</button>
        </form>
    <?php else: ?>
        <form method="post">
            <label>Ваше ім'я: <input type="text" name="name" required></label>
            <button type="submit">Зберегти в cookie</button>
        </form>
    <?php endif; ?>
    <p><a href="../index.php">← На головну</a></p>
</body>
</html>