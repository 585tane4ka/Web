<?php
declare(strict_types=1);
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$username = htmlspecialchars((string)$_SESSION['username'], ENT_QUOTES, 'UTF-8');
$email    = htmlspecialchars((string)$_SESSION['email'], ENT_QUOTES, 'UTF-8');
$userId   = (int)$_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вітаємо! — Захищена сторінка</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 520px; margin: 50px auto; padding: 0 20px; background: #f6f8fa; color: #24292f; }
        .card { background: #fff; border: 1px solid #d0d7de; border-left: 5px solid #2da44e; border-radius: 8px; padding: 24px; }
        h2 { color: #1a7f37; margin-top: 0; }
        .btn { display: inline-block; margin-top: 14px; padding: 9px 16px; background: #cf222e; color: #fff; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Вітаємо, <?= $username ?>!</h2>
        <p>Ви успішно авторизувалися та маєте доступ до захищеної сторінки.</p>
        <ul>
            <li><strong>ID у базі даних:</strong> <?= $userId ?></li>
            <li><strong>Ім'я користувача:</strong> <?= $username ?></li>
            <li><strong>Email:</strong> <?= $email ?></li>
        </ul>
        <a class="btn" href="logout.php">Вийти</a>
    </div>
</body>
</html>