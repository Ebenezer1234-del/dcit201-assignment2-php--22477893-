<?php
// FULL NAME: EBENEZER QUAYE LARYEA
// STUDENT ID: 22477893
// QUESTION 4


declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = "# " . $this->title . PHP_EOL . PHP_EOL;
        $headerRow = "| " . implode(' | ', $columns) . " |";
        $separator = "| " . implode(' | ', array_fill(0, count($columns), '---')) . " |";
        return $heading . $headerRow . PHP_EOL . $separator;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(' | ', $row) . " |";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}