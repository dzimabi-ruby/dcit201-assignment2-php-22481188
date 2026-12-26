<?php
declare(strict_types=1);
// Name: DZIMABI RUBY
// Student ID: 22481188
// Question 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
