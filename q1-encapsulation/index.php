<?php
// FULL NAME: EBENEZER QUAYE LARYEA
// STUDENT ID: 22477893
// QUESTION 1

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22477893', '  Ama Mensah  ');
echo "Name: " . $record->getName() . PHP_EOL;
echo "Student ID: " . $record->studentId . PHP_EOL;
echo PHP_EOL;

echo "=== Adding scores ===" . PHP_EOL;
echo "DCIT 201 (85): " . var_export($record->addScore('DCIT 201', 85), true) . PHP_EOL;
echo "DCIT 202 (72.5): " . var_export($record->addScore('DCIT 202', 72.5), true) . PHP_EOL;
echo "MATH 101 (58): " . var_export($record->addScore('MATH 101', 58), true) . PHP_EOL;
echo "DCIT 203 (101, above 100): " . var_export($record->addScore('DCIT 203', 101), true) . PHP_EOL;
echo "DCIT 201 again (duplicate): " . var_export($record->addScore('DCIT 201', 90), true) . PHP_EOL;
echo "dcit204 (bad code format): " . var_export($record->addScore('dcit204', 70), true) . PHP_EOL;
echo PHP_EOL;

echo "=== Summary ===" . PHP_EOL;
echo "Courses added: " . $record->getCourseCount() . PHP_EOL;
echo "Average: " . $record->getAverage() . PHP_EOL;
echo "DCIT 201 grade: " . $record->getGrade('DCIT 201') . PHP_EOL;
echo "DCIT 202 grade: " . $record->getGrade('DCIT 202') . PHP_EOL;
echo "MATH 101 grade: " . $record->getGrade('MATH 101') . PHP_EOL;
echo "DCIT 999 grade: " . $record->getGrade('DCIT 999') . PHP_EOL;
echo PHP_EOL;

echo "=== Protection ===" . PHP_EOL;
try {
    $record->setName('   ');
    echo "Empty name accepted" . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . PHP_EOL;
}
try {
    echo $record->scores;
} catch (Error $e) {
    echo "Reading scores rejected: " . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '87654321';
    echo "Student ID changed" . PHP_EOL;
} catch (Error $e) {
    echo "Changing student ID rejected: " . $e->getMessage() . PHP_EOL;
}
