<?php
// FULL NAME: EBENEZER QUAYE LARYEA
// STUDENT ID: 22477893
// QUESTION 4


declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $relativePath = 'output/' . $basename . '.' . $e->getFileExtension();

    $folder = __DIR__ . '/output';
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    file_put_contents(__DIR__ . '/' . $relativePath, $e->export($rows));
    return $relativePath;
}