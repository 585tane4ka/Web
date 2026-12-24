<?php
session_start();

// Демо-облікові дані для входу
$validLogin = 'tetyana';
$validPass  = '12345';

// Вихід із сесії
if (isset($_POST['logout'])) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
    header('Location: ../index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'], $_POST['password'])) {
    $login = trim($_POST['login']);
    $pass  = $_POST['password'];

    if ($login === $validLogin && $pass === $validPass) {
        $_SESSION['user'] = $login;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Невірний логін або пароль (спробуйте: tetyana / 12345).';
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 2 — $_SESSION</title>
</head>
<body>
    <h2>2. Робота з $_SESSION</h2>
    <?php if (isset($_SESSION['user'])): ?>
        <p><strong>Вітаємо, <?= htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8') ?>!</strong> Ви успішно увійшли в систему.</p>
        <form method="post">
            <button type="submit" name="logout" value="1">Вихід</button>
        </form>
    <?php else: ?>
        <?php if ($error !== ''): ?>
            <p style="color: red;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form method="post">
            <label>Логін: <input type="text" name="login" required></label><br><br>
            <label>Пароль: <input type="password" name="password" required></label><br><br>
            <button type="submit">Увійти</button>
        </form>
        <p><small>Тестові дані: логін <code>tetyana</code>, пароль <code>12345</code></small></p>
    <?php endif; ?>
    <p><a href="../index.php">← На головну</a></p>
</body>
</html>