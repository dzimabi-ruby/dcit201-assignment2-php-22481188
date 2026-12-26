<?php
declare(strict_types=1);
// Name: DZIMABI RUBY
// Student ID: 22481188
// Question 4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
