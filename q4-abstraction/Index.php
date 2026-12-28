<?php
// FULL NAME: EBENEZER QUAYE LARYEA
// STUDENT ID: 22477893
// QUESTION 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['student' => 'Ama Mensah', 'course' => 'DCIT 201', 'score' => 85],
    ['student' => 'Kwame Asante', 'course' => 'DCIT 201', 'score' => 72.5],
    ['student' => 'Quaye Ebenezer', 'course' => 'DCIT 201', 'score' => 58],
];

$date = '2027-01-01';
$csv = new CsvExporter('Lab Scores', $date);
$md = new MarkdownExporter('Lab Scores', $date);

echo "=== CSV export ===" . PHP_EOL;
echo $csv->export($rows) . PHP_EOL . PHP_EOL;

echo "=== Markdown export ===" . PHP_EOL;
echo $md->export($rows) . PHP_EOL . PHP_EOL;

echo "=== Saving files ===" . PHP_EOL;
echo "Saved: " . saveReport($csv, $rows, 'lab_scores') . PHP_EOL;
echo "Saved: " . saveReport($md, $rows, 'lab_scores') . PHP_EOL;
echo PHP_EOL;

echo "=== Abstract class check ===" . PHP_EOL;
try {
    $report = new ReportExporter('Lab Scores', $date); //this means that because it is an abstract class, it cannot be instantiated. 
    echo "Created" . PHP_EOL;
} catch (Error $e) {
    echo "Rejected: " . $e->getMessage() . PHP_EOL;
}