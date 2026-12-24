<?php
$start = microtime(true);

$cacheDir  = __DIR__ . '/cache';
$cacheFile = $cacheDir . '/report.html';
$cacheTtl  = 600; // 10 хвилин (600 секунд)

if (!is_dir($cacheDir)) {
    mkdir($cacheDir, 0775, true);
}

$fromCache = false;

if (file_exists($cacheFile) && (time() - filemtime($cacheFile) < $cacheTtl)) {
    $reportHtml = file_get_contents($cacheFile);
    $fromCache = true;
} else {
    // Симуляція тривалої обробки
    sleep(3);

    $names = ['Олена', 'Ілля', 'Максим', 'Тетяна', 'Андрій', 'Софія', 'Дмитро', 'Наталія'];
    $rows = '';
    for ($i = 1; $i <= 1000; $i++) {
        $name = $names[array_rand($names)];
        $sum  = number_format(rand(100, 9999) + rand(0, 99) / 100, 2, '.', ' ');
        $date = date('Y-m-d', strtotime('-' . rand(0, 365) . ' days'));
        $rows .= "<tr><td>{$i}</td><td>{$name}</td><td>{$sum} грн</td><td>{$date}</td></tr>\n";
    }

    $generatedAt = date('Y-m-d H:i:s');
    $reportHtml = "<h2>Звіт (1000 рядків), згенеровано: {$generatedAt}</h2>\n"
                . "<table border='1' cellpadding='4' cellspacing='0'>\n"
                . "<thead><tr><th>#</th><th>Ім'я</th><th>Сума</th><th>Дата</th></tr></thead>\n"
                . "<tbody>\n{$rows}</tbody>\n</table>";

    file_put_contents($cacheFile, $reportHtml);
}

$elapsed = round((microtime(true) - $start) * 1000, 2);
$sourceText = $fromCache
    ? 'з файлового кешу (cache/report.html)'
    : 'згенеровано заново (із затримкою sleep(3))';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Серверне кешування у файл — generate-report.php</title>
    <link rel="stylesheet" href="cached-style.php">
</head>
<body>
    <div class="card">
        <h1>Серверне кешування у файл</h1>
        <p><strong>Джерело:</strong> <?= htmlspecialchars($sourceText, ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Час виконання:</strong> <?= $elapsed ?> мс</p>
        <p>
            <a class="btn" href="generate-report.php">Оновити</a>
            <a class="btn btn-danger" href="clear-cache.php?type=file">Очистити файловий кеш</a>
            <a class="btn" href="index.html">← На головну</a>
        </p>
    </div>
    <div class="card">
        <?= $reportHtml ?>
    </div>
</body>
</html>