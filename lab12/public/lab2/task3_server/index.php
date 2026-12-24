<?php
$clientIp  = $_SERVER['REMOTE_ADDR'] ?? 'невідомо';
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'невідомо';
$script    = $_SERVER['PHP_SELF'] ?? 'невідомо';
$method    = $_SERVER['REQUEST_METHOD'] ?? 'невідомо';
$filePath  = $_SERVER['SCRIPT_FILENAME'] ?? __FILE__;
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 3 — $_SERVER</title>
</head>
<body>
    <h2>3. Інформація про сервер та запит ($_SERVER)</h2>
    <ul>
        <li><strong>IP-адреса клієнта:</strong> <?= htmlspecialchars($clientIp, ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Браузер (HTTP_USER_AGENT):</strong> <?= htmlspecialchars($userAgent, ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Назва скрипта (PHP_SELF):</strong> <?= htmlspecialchars($script, ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Метод запиту:</strong> <?= htmlspecialchars($method, ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Шлях до файлу на сервері:</strong> <?= htmlspecialchars($filePath, ENT_QUOTES, 'UTF-8') ?></li>
    </ul>

    <h3>Перевірка редиректу (тільки POST)</h3>
    <form action="only_post.php" method="post">
        <button type="submit">Надіслати POST на only_post.php</button>
    </form>
    <p><a href="only_post.php">Спробувати відкрити only_post.php через GET (перенаправить назад)</a></p>
    <p><a href="../index.php">← На головну</a></p>
</body>
</html>