<?php
// FULL NAME: EBENEZER QUAYE LARYEA
// STUDENT ID: 22477893
// QUESTION 2


declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::MTN, '0594396980'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

echo "=== Checkout for GHS 200 ===" . PHP_EOL;
$feeTotal = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200.00) . PHP_EOL;
    $feeTotal += $method->getFee(200.00);
}
echo PHP_EOL;
echo "Total of all fees: GHS " . sprintf("%.2f", $feeTotal) . PHP_EOL;
echo PHP_EOL;

echo "=== Invalid mobile money number ===" . PHP_EOL;
try {
    $bad = new MobileMoney(Network::Telecel, '24123456');
    echo "Accepted" . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . PHP_EOL;
}