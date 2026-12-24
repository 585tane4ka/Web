<?php
$logFile = __DIR__ . '/log.txt';
$status = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $text = trim($_POST['message']);
    if ($text !== '') {
        $entry = '[' . date('Y-m-d H:i:s') . '] ' . $text . PHP_EOL;
        file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
        $status = 'Текст успішно записано у файл log.txt.';
    } else {
        $status = 'Повідомлення не може бути порожнім.';
    }
}

$content = '';
if (file_exists($logFile)) {
    $content = file_get_contents($logFile);
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Читання та запис у log.txt</title>
</head>
<body>
    <h2>Вміст файлу log.txt</h2>

    <?php if ($status !== ''): ?>
        <p><strong><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></strong></p>
    <?php endif; ?>

    <?php if ($content !== ''): ?>
        <pre style="background: #f4f5f7; padding: 12px; border: 1px solid #ccc;"><?= htmlspecialchars($content, ENT_QUOTES, 'UTF-8') ?></pre>
    <?php else: ?>
        <p>Файл log.txt поки що порожній або ще не створений.</p>
    <?php endif; ?>

    <p>
        <a href="index.html">← Назад до форм</a> |
        <a href="list.php">Список файлів у uploads/</a>
    </p>
</body>
</html>