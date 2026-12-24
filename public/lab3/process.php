<?php
$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0775, true);
}

$allowedExt = ['png', 'jpg', 'jpeg'];
$maxSize    = 2 * 1024 * 1024; // 2 МБ

$message = '';
$fileInfo = null;
$savedName = '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

if (!isset($_FILES['user_file']) || $_FILES['user_file']['error'] !== UPLOAD_ERR_OK) {
    $message = 'Помилка завантаження файлу.';
} else {
    $file = $_FILES['user_file'];

    if (!is_uploaded_file($file['tmp_name'])) {
        $message = 'Файл не було завантажено коректним способом.';
    } else {
        $originalName = basename($file['name']);
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $baseName = pathinfo($originalName, PATHINFO_FILENAME);

        if (!in_array($ext, $allowedExt, true)) {
            $message = 'Недопустимий формат. Дозволено лише: png, jpg, jpeg.';
        } elseif ($file['size'] > $maxSize) {
            $message = 'Файл занадто великий. Максимальний розмір — 2 МБ.';
        } else {
            $targetName = $originalName;
            $targetPath = $uploadDir . $targetName;
            $renamedNote = '';

            // Перевірка наявності файлу з таким же ім'ям
            if (file_exists($targetPath)) {
                $uniqueSuffix = date('Ymd_His') . '_' . random_int(100, 999);
                $targetName = $baseName . '_' . $uniqueSuffix . '.' . $ext;
                $targetPath = $uploadDir . $targetName;
                $renamedNote = "Файл з ім'ям «{$originalName}» вже існував, тому його збережено як «{$targetName}».";
            }

            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                $savedName = $targetName;
                $sizeKb = round($file['size'] / 1024, 2);
                $fileInfo = [
                    'name' => $targetName,
                    'type' => $file['type'],
                    'size_kb' => $sizeKb,
                    'note' => $renamedNote,
                ];
            } else {
                $message = 'Не вдалося перемістити файл у папку uploads.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Результат завантаження файлу</title>
</head>
<body>
    <h2>Результат завантаження</h2>

    <?php if ($fileInfo): ?>
        <?php if ($fileInfo['note'] !== ''): ?>
            <p style="color: #9a6700;"><strong>Увага:</strong> <?= htmlspecialchars($fileInfo['note'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <ul>
            <li><strong>Ім'я файлу:</strong> <?= htmlspecialchars($fileInfo['name'], ENT_QUOTES, 'UTF-8') ?></li>
            <li><strong>Тип файлу:</strong> <?= htmlspecialchars($fileInfo['type'], ENT_QUOTES, 'UTF-8') ?></li>
            <li><strong>Розмір:</strong> <?= $fileInfo['size_kb'] ?> КБ</li>
        </ul>
        <p>
            <a href="uploads/<?= rawurlencode($savedName) ?>" download>Завантажити файл назад</a>
        </p>
    <?php else: ?>
        <p style="color: red;"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <p>
        <a href="index.html">← Назад до форм</a> |
        <a href="list.php">Список усіх файлів</a>
    </p>
</body>
</html>