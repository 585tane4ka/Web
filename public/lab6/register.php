<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $email === '' || $password === '') {
        $error = 'Усі поля обов’язкові для заповнення.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Некоректний формат електронної пошти.';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль має містити щонайменше 6 символів.';
    } else {
        // Перевірка унікальності username та email
        $check = $pdo->prepare('SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1');
        $check->execute([':username' => $username, ':email' => $email]);

        if ($check->fetch()) {
            $error = 'Користувач із таким іменем або email вже існує.';
        } else {
            // Безпечне хешування для коректної роботи password_verify() у login.php
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare('INSERT INTO users (username, email, password) VALUES (:username, :email, :password)');
            $stmt->execute([
                ':username' => $username,
                ':email'    => $email,
                ':password' => $hashedPassword,
            ]);

            $success = 'Реєстрація успішна! Тепер ви можете увійти.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Реєстрація — Лабораторна № 6</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 440px; margin: 50px auto; padding: 0 20px; background: #f6f8fa; color: #24292f; }
        .card { background: #fff; border: 1px solid #d0d7de; border-radius: 8px; padding: 24px; }
        h2 { color: #1f4e79; margin-top: 0; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; box-sizing: border-box; padding: 8px 10px; margin-top: 4px; border: 1px solid #d0d7de; border-radius: 6px; }
        button { width: 100%; margin-top: 18px; padding: 10px; background: #2da44e; color: #fff; border: none; border-radius: 6px; font-size: 15px; cursor: pointer; }
        .msg { padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        .err { background: #ffebe9; color: #cf222e; border: 1px solid #ff8182; }
        .ok  { background: #dafbe1; color: #1a7f37; border: 1px solid #4ac26b; }
        p.links { text-align: center; margin-top: 14px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Реєстрація</h2>
        <?php if ($error !== ''): ?>
            <div class="msg err"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <?php if ($success !== ''): ?>
            <div class="msg ok"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="post" action="register.php">
            <label for="username">Ім'я користувача:</label>
            <input type="text" id="username" name="username" required maxlength="50">

            <label for="email">Електронна пошта:</label>
            <input type="email" id="email" name="email" required maxlength="100">

            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" required minlength="6">

            <button type="submit">Зареєструватися</button>
        </form>
        <p class="links">Вже є акаунт? <a href="login.php">Увійти</a> | <a href="index.php">На головну</a></p>
    </div>
</body>
</html>