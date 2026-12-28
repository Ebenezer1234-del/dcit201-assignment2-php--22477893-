<?php
// FULL NAME: EBENEZER QUAYE LARYEA
// STUDENT ID: 22477893
// QUESTION 4

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    // The same steps for every format. Subclasses cannot change them.
    final public function export(array $rows): string
    {
        $columns = count($rows) > 0 ? array_keys($rows[0]) : [];

        $lines = [];
        $lines[] = $this->formatHeader($columns);
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = '';
        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines);
    }

    // Each format must provide these
    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: " . $count . " | " . $this->stamp($this->date);
    }
}