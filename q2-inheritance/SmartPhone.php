<?
// FULL NAME: EBENEZER QUAYE LARYEA
// STUDENT ID: 22477893
// QUESTION 2
declare(strict_types=1);
require_once __DIR__ . '/ElectronicItem.php';

class  SmartPhone extends ElectronicItem{
public function __construct(string $name, float $price, string $sku, int $warrantyMonths,private int $storageGB)
{
    parent::__construct($name, $price, $sku, $warrantyMonths);
}

public function getSummary(): string
{
    return parent::getSummary() . " | Storage Capacity: " . $this->storageGB . " GB";}






}