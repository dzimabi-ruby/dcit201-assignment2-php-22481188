<?php
declare(strict_types=1);
// Name: DZIMABI RUBY
// Student ID: 22481188
// Question 2

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(string $name, float $price, string $sku, private string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        // Y-m-d strings compare correctly in date order
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Expires: ' . $this->expiryDate;
    }
}

