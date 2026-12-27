<?php
// FULL NAME: EBENEZER QUAYE LARYEA
// STUDENT ID: 22477893
// QUESTION 3

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/Network.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (strlen($phone) !== 10 || !ctype_digit($phone) || !str_starts_with($phone, '0')) {
            throw new InvalidArgumentException("Mobile money number must be 10 digits starting with 0.");
        }
    }

    public function getName(): string
    {
        return "Mobile Money (" . $this->network->value . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 1/100;
    }
}