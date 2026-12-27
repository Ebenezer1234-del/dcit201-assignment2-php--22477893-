<?php
// FULL NAME: EBENEZER QUAYE LARYEA
// STUDENT ID: 22477893
// QUESTION 2

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2027-01-04';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 15.50, 'FD-002', '2026-12-20');
$speaker = new ElectronicItem('Bluetooth Speaker', 250.00, 'EL-001', 12);
$phone = new SmartPhone('Smartphone Pro', 1200.00, 'PH-001', 24, 128);

echo "=== Product summaries ===" . PHP_EOL;
echo $rice->getSummary() . PHP_EOL;
echo $milk->getSummary() . PHP_EOL;
echo $speaker->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;
echo PHP_EOL;

echo "=== Expiry check (Today's date is $today) ===" . PHP_EOL;
echo "Jasmine Rice expired? " . var_export($rice->isExpired($today), true) . PHP_EOL;
echo "Fresh Milk expired? " . var_export($milk->isExpired($today), true) . PHP_EOL;
echo PHP_EOL;

echo "=== Discount on the phone ===" . PHP_EOL;
$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;
echo PHP_EOL;

echo "=== Inheritance checks ===" . PHP_EOL;
echo "Is SmartPhone a Product? " . var_export($phone instanceof Product, true) . PHP_EOL;
echo "Parent of SmartPhone: " . get_parent_class($phone) . PHP_EOL;
echo "Parent of ElectronicItem: " . get_parent_class('ElectronicItem') . PHP_EOL;