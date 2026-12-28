<?php
// FULL NAME: EBENEZER QUAYE LARYEA
// STUDENT ID: 22477893
// QUESTION 2
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return "Bank transfer (" . $this->bankName . ")";
    }

    public function getFee(float $amount): float
    {
        // The Flat fee, whatever the amount is
        return 3.50;
    }
}