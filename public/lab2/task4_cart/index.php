<?php
session_start();

$catalog = [
    'Клавіатура GamePro' => 3200,
    'Навушники Philips'  => 1800,
    'Мишка бездротова'   => 950,
];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$history = [];
if (!empty($_COOKIE['previous_purchases'])) {
    $decoded = json_decode($_COOKIE['previous_purchases'], true);
    if (is_array($decoded)) {
        $history = $decoded;
    }
}

// Додавання товару до корзини (сесія) та історії (cookie)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item'])) {
    $item = $_POST['item'];
    if (array_key_exists($item, $catalog)) {
        $_SESSION['cart'][] = $item;

        if (!in_array($item, $history, true)) {
            $history[] = $item;
            setcookie('previous_purchases', json_encode($history, JSON_UNESCAPED_UNICODE), time() + 7 * 24 * 60 * 60, '/');
        }
        header('Location: index.php');
        exit;
    }
}

// Очищення тільки поточної корзини (історія в cookie залишається)
if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 4 — Корзина покупок</title>
</head>
<body>
    <h2>4. Корзина покупок ($_SESSION + $_COOKIE)</h2>

    <h3>Каталог товарів</h3>
    <?php foreach ($catalog as $name => $price): ?>
        <form method="post" style="margin-bottom: 8px;">
            <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?> — <?= $price ?> грн
            <button type="submit" name="item" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">Додати в корзину</button>
        </form>
    <?php endforeach; ?>

    <h3>Поточна корзина (зберігається в $_SESSION)</h3>
    <?php if (!empty($_SESSION['cart'])): ?>
        <ul>
            <?php foreach ($_SESSION['cart'] as $cItem): ?>
                <li><?= htmlspecialchars($cItem, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
        <form method="post">
            <button type="submit" name="clear_cart" value="1">Очистити поточну корзину</button>
        </form>
    <?php else: ?>
        <p>Корзина порожня.</p>
    <?php endif; ?>

    <h3>Попередні покупки (зберігаються в $_COOKIE)</h3>
    <?php if (!empty($history)): ?>
        <ul>
            <?php foreach ($history as $hItem): ?>
                <li><?= htmlspecialchars($hItem, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Історія попередніх покупок порожня.</p>
    <?php endif; ?>

    <p><a href="../index.php">← На головну</a></p>
</body>
</html>