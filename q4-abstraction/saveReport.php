<?php
declare(strict_types=1);
// Name: DZIMABI RUBY
// Student ID: 22481188
// Question 4

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir('output')) {
        mkdir('output');
    }
    $path = 'output/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}

