<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: welcome.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Введіть ім’я користувача та пароль.';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, email, password FROM users WHERE username = :username LIMIT 1');
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email']    = $user['email'];
            header('Location: welcome.php');
            exit;
        } else {
            $error = 'Невірне ім’я користувача або пароль.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вхід — Лабораторна № 6</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 440px; margin: 50px auto; padding: 0 20px; background: #f6f8fa; color: #24292f; }
        .card { background: #fff; border: 1px solid #d0d7de; border-radius: 8px; padding: 24px; }
        h2 { color: #1f4e79; margin-top: 0; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; box-sizing: border-box; padding: 8px 10px; margin-top: 4px; border: 1px solid #d0d7de; border-radius: 6px; }
        button { width: 100%; margin-top: 18px; padding: 10px; background: #1f4e79; color: #fff; border: none; border-radius: 6px; font-size: 15px; cursor: pointer; }
        .err { padding: 10px; border-radius: 6px; margin-bottom: 12px; background: #ffebe9; color: #cf222e; border: 1px solid #ff8182; }
        p.links { text-align: center; margin-top: 14px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Вхід у систему</h2>
        <?php if ($error !== ''): ?>
            <div class="err"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="post" action="login.php">
            <label for="username">Ім'я користувача:</label>
            <input type="text" id="username" name="username" required maxlength="50">

            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Увійти</button>
        </form>
        <p class="links">Немає акаунту? <a href="register.php">Реєстрація</a> | <a href="index.php">На головну</a></p>
    </div>
</body>
</html>