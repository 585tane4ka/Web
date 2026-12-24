<?php
$uploadDir = __DIR__ . '/uploads/';
$files = [];

if (is_dir($uploadDir)) {
    $items = scandir($uploadDir);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $fullPath = $uploadDir . $item;
        if (is_file($fullPath)) {
            $files[] = [
                'name' => $item,
                'size_kb' => round(filesize($fullPath) / 1024, 2),
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Список файлів у uploads/</title>
</head>
<body>
    <h2>Список завантажених файлів (uploads/)</h2>

    <?php if (!empty($files)): ?>
        <ul>
            <?php foreach ($files as $f): ?>
                <li>
                    <?= htmlspecialchars($f['name'], ENT_QUOTES, 'UTF-8') ?>
                    (<?= $f['size_kb'] ?> КБ) —
                    <a href="uploads/<?= rawurlencode($f['name']) ?>" download>Завантажити</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>У папці uploads/ поки що немає жодного файлу.</p>
    <?php endif; ?>

    <p>
        <a href="index.html">← Назад до форм</a> |
        <a href="text.php">Переглянути log.txt</a>
    </p>
</body>
</html>