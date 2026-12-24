<?php
declare(strict_types=1);
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: welcome.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота № 6 — PHP + MySQL</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 520px; margin: 50px auto; padding: 0 20px; background: #f6f8fa; color: #24292f; }
        .card { background: #fff; border: 1px solid #d0d7de; border-radius: 8px; padding: 24px; text-align: center; }
        h1 { color: #1f4e79; font-size: 22px; }
        .btn { display: inline-block; padding: 10px 18px; margin: 8px; background: #1f4e79; color: #fff; text-decoration: none; border-radius: 6px; }
        .btn-sec { background: #2da44e; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Лабораторна робота № 6</h1>
        <p>Авторизація та реєстрація користувачів (PHP + MySQL + PDO)</p>
        <a class="btn" href="login.php">Увійти</a>
        <a class="btn btn-sec" href="register.php">Реєстрація</a>
    </div>
</body>
</html>