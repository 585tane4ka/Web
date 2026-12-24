<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Будь ласка, надішліть дані через <a href='index.html'>форму</a>.";
    exit;
}

$rawFirstName = $_POST['first_name'] ?? null;
$rawLastName  = $_POST['last_name'] ?? null;

// Перевірка типу даних (очікуємо рядки) та на пусті значення
if (!is_string($rawFirstName) || !is_string($rawLastName)) {
    echo "Помилка: некоректний тип даних. <a href='index.html'>Повернутися</a>";
    exit;
}

$firstName = trim($rawFirstName);
$lastName  = trim($rawLastName);

if ($firstName === '' || $lastName === '') {
    echo "Помилка: поля «Ім'я» та «Прізвище» не повинні бути порожніми. <a href='index.html'>Повернутися</a>";
    exit;
}

$safeFirstName = htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8');
$safeLastName  = htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8');

echo "<h2>Вітаємо, {$safeFirstName} {$safeLastName}!</h2>";
echo "<p><a href='index.html'>Назад до форми</a></p>";