<?php
$maxAge = 86400; // 1 день

header('Content-Type: image/png');
header('Cache-Control: public, max-age=' . $maxAge);
header('Expires: ' . gmdate('D, d M Y H:i:s', time() + $maxAge) . ' GMT');

// Генеруємо просте PNG-зображення 1x1 або беремо готове, якщо GD відсутній
// Нижче — готовий валідний PNG-банер (16x16 синій квадрат) у base64,
// щоб не залежати від розширення GD у Docker-образі
echo base64_decode(
    'iVBORw0KGgoAAAANSUhEUgAAAEAAAABACAIAAAAlC+aJAAAAWElEQVR42u3PQQ0AAAgEoNvf' .
    'tE0w8cCAJgAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAB8zZ5c5Q4AAAEAAAAASUVORK5CYII='
);