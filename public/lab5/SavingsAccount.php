<?php
declare(strict_types=1);

require_once __DIR__ . '/BankAccount.php';

class SavingsAccount extends BankAccount
{
    public static float $interestRate = 0.05; // 5% річних

    public function applyInterest(): float
    {
        $interest = round($this->balance * self::$interestRate, 2);
        $this->balance += $interest;
        return $interest;
    }
}