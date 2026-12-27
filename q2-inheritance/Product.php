<?
// FULL NAME: EBENEZER QUAYE LARYEA
// STUDENT ID: 22477893
// QUESTION 2

declare(strict_types=1);
class Product{
public function __construct(protected string $name,protected float $price,private string $sku ){}

final public function getSku():string
    {return $this->sku;
    }
final public function getPrice():float
{return $this->price;

}

public function getSummary(): string
{
    return sprintf('%s (%s) -GHS %.2f',$this->name,$this->sku,$this->price);
}
//The discpount method
public function applyDiscount(float $percent): void
    {
        $this->price = $this->price - ($this->price * $percent / 100);
    }


}