<?php
declare(strict_types=1);

require_once __DIR__ . '/AccountInterface.php';
require_once __DIR__ . '/BankAccount.php';
require_once __DIR__ . '/SavingsAccount.php';

$logs = [];

function logEvent(array &$logs, string $title, string $text, string $type = 'ok'): void
{
    $logs[] = ['title' => $title, 'text' => $text, 'type' => $type];
}

// 1. Тестування BankAccount
try {
    $mainAccount = new BankAccount(500.0, 'USD');
    logEvent($logs, 'Створення BankAccount', "Відкрито рахунок. Баланс: {$mainAccount->getBalance()} {$mainAccount->getCurrency()} (MIN_BALANCE = " . BankAccount::MIN_BALANCE . ").");

    $mainAccount->deposit(250.50);
    logEvent($logs, 'Поповнення (+250.50 USD)', "Поточний баланс: {$mainAccount->getBalance()} {$mainAccount->getCurrency()}.");

    $mainAccount->withdraw(120.00);
    logEvent($logs, 'Зняття (-120.00 USD)', "Поточний баланс: {$mainAccount->getBalance()} {$mainAccount->getCurrency()}.");
} catch (Exception $e) {
    logEvent($logs, 'Помилка BankAccount', $e->getMessage(), 'error');
}

// 2. Перевірка винятків на BankAccount
try {
    $mainAccount->withdraw(10000.00);
} catch (Exception $e) {
    logEvent($logs, 'Спроба зняти 10000.00 USD', 'Виняток: ' . $e->getMessage(), 'error');
}

try {
    $mainAccount->deposit(-50.00);
} catch (Exception $e) {
    logEvent($logs, 'Спроба поповнити на -50.00 USD', 'Виняток: ' . $e->getMessage(), 'error');
}

try {
    $mainAccount->withdraw(-20.00);
} catch (Exception $e) {
    logEvent($logs, 'Спроба зняти -20.00 USD', 'Виняток: ' . $e->getMessage(), 'error');
}

// 3. Тестування SavingsAccount (спадкування та статична ставка)
try {
    SavingsAccount::$interestRate = 0.08; // 8%
    $savings = new SavingsAccount(1000.0, 'EUR');
    logEvent($logs, 'Створення SavingsAccount', "Відкрито накопичувальний рахунок. Баланс: {$savings->getBalance()} {$savings->getCurrency()}. Ставка: " . (SavingsAccount::$interestRate * 100) . "%.");

    $savings->deposit(200.0);
    logEvent($logs, 'Поповнення (+200.00 EUR)', "Поточний баланс: {$savings->getBalance()} {$savings->getCurrency()}.");

    $added = $savings->applyInterest();
    logEvent($logs, 'Нарахування відсотків applyInterest()', "Нараховано: +{$added} {$savings->getCurrency()}. Новий баланс: {$savings->getBalance()} {$savings->getCurrency()}.");

    $savings->withdraw(150.0);
    logEvent($logs, 'Зняття (-150.00 EUR)', "Поточний баланс: {$savings->getBalance()} {$savings->getCurrency()}.");

    $savings->withdraw(5000.0);
} catch (Exception $e) {
    logEvent($logs, 'Спроба зняти 5000.00 EUR із SavingsAccount', 'Виняток: ' . $e->getMessage(), 'error');
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота № 5 — ООП в PHP</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 820px; margin: 30px auto; padding: 0 20px; background: #f6f8fa; color: #24292f; }
        h1 { color: #1f4e79; }
        .item { background: #fff; border: 1px solid #d0d7de; border-left: 5px solid #1a7f37; border-radius: 6px; padding: 12px 16px; margin-bottom: 10px; }
        .item.error { border-left-color: #cf222e; background: #fff8f8; }
        .title { font-weight: bold; margin-bottom: 4px; }
    </style>
</head>
<body>
    <h1>Лабораторна робота № 5: ООП в PHP</h1>
    <p>Тестування інтерфейсу <code>AccountInterface</code>, класів <code>BankAccount</code> і <code>SavingsAccount</code> та обробки винятків.</p>

    <?php foreach ($logs as $row): ?>
        <div class="item <?= $row['type'] === 'error' ? 'error' : '' ?>">
            <div class="title"><?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?></div>
            <div><?= htmlspecialchars($row['text'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>
    <?php endforeach; ?>
</body>
</html>