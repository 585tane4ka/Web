<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>POST успішний</title>
</head>
<body>
    <h2>Запит прийнято!</h2>
    <p>Метод запиту: <strong><?= htmlspecialchars($_SERVER['REQUEST_METHOD'], ENT_QUOTES, 'UTF-8') ?></strong></p>
    <p><a href="index.php">← Назад до $_SERVER</a></p>
</body>
</html>