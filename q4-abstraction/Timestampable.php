<?php
// FULL NAME: EBENEZER QUAYE LARYEA
// STUDENT ID: 22477893
// QUESTION 4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}