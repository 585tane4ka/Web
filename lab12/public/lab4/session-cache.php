<?php
$start = microtime(true);
session_start();

function generateData(): array {
    sleep(2); // симуляція навантаження
    return [
        'usd' => rand(35, 40),
        'eur' => rand(38, 43),
        'generated_at' => date('H:i:s'),
    ];
}

$cacheTtl = 600; // 10 хвилин

if (isset($_SESSION['cached_data'], $_SESSION['cached_time'])) {
    $age = time() - $_SESSION['cached_time'];
    if ($age < $cacheTtl) {
        $data = $_SESSION['cached_data'];
        $source = "з кешу сесії (вік: {$age} с)";
    } else {
        $data = generateData();
        $_SESSION['cached_data'] = $data;
        $_SESSION['cached_time'] = time();
        $source = 'оновлено кеш сесії (пройшло понад 10 хв)';
    }
} else {
    $data = generateData();
    $_SESSION['cached_data'] = $data;
    $_SESSION['cached_time'] = time();
    $source = 'створено новий кеш сесії (із затримкою sleep(2))';
}

$elapsed = round((microtime(true) - $start) * 1000, 2);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Серверне кешування через сесію — session-cache.php</title>
    <link rel="stylesheet" href="cached-style.php">
</head>
<body>
    <div class="card">
        <h1>Серверне кешування через PHP-сесію</h1>
        <p><strong>Дані:</strong> <code><?= htmlspecialchars(json_encode($data, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?></code></p>
        <p><strong>Джерело:</strong> <?= htmlspecialchars($source, ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Час виконання:</strong> <?= $elapsed ?> мс</p>
        <p>
            <a class="btn" href="session-cache.php">Оновити</a>
            <a class="btn btn-danger" href="clear-cache.php?type=session">Очистити кеш сесії</a>
            <a class="btn" href="index.html">← На головну</a>
        </p>
    </div>
</body>
</html>