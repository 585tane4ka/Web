<?php
session_start();

$timeout = 300; // 5 хвилин (300 секунд)
$status = '';

if (isset($_SESSION['last_activity'])) {
    $inactive = time() - $_SESSION['last_activity'];
    if ($inactive > $timeout) {
        session_unset();
        session_destroy();
        session_start();
        $status = 'Сесію автоматично завершено через неактивність понад 5 хвилин.';
    } else {
        $remaining = $timeout - $inactive;
        $status = "Сесія активна. Неактивність: {$inactive} с. До завершення залишилось: {$remaining} с.";
    }
} else {
    $status = 'Створено нову сесію. Таймер активності запущено.';
}

$_SESSION['last_activity'] = time();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 5 — Час активності сесії</title>
</head>
<body>
    <h2>5. Робота з часом активності сесії</h2>
    <p><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></p>
    <p>Останній час активності (<code>$_SESSION['last_activity']</code>): <strong><?= date('H:i:s', $_SESSION['last_activity']) ?></strong></p>
    <p><a href="index.php">Оновити сторінку</a> | <a href="../index.php">← На головну</a></p>
</body>
</html>