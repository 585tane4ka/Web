<?php
declare(strict_types=1);

require_once __DIR__ . '/AccountInterface.php';

class BankAccount implements AccountInterface
{
    public const MIN_BALANCE = 0.0;

    protected float $balance;
    protected string $currency;

    public function __construct(float $initialBalance = 0.0, string $currency = 'USD')
    {
        if ($initialBalance < self::MIN_BALANCE) {
            throw new Exception('Початковий баланс не може бути меншим за мінімальний (' . self::MIN_BALANCE . ' ' . $currency . ').');
        }
        $this->balance = $initialBalance;
        $this->currency = $currency;
    }

    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            throw new Exception('Некоректна сума для поповнення: сума має бути більшою за 0.');
        }
        $this->balance += $amount;
    }

    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            throw new Exception('Некоректна сума для зняття: сума має бути більшою за 0.');
        }
        if ($amount > $this->balance || ($this->balance - $amount) < self::MIN_BALANCE) {
            throw new Exception('Недостатньо коштів');
        }
        $this->balance -= $amount;
    }

    public function getBalance(): float
    {
        return round($this->balance, 2);
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }
}