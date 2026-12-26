<?php
declare(strict_types=1);
// Name: DZIMABI RUBY
// Student ID: 22481188
// Question 3

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
