<?php
declare(strict_types=1);
// Name: DZIMABI RUBY
// Student ID: 22481188
// Question 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['id' => '10000001', 'name' => 'Ama Mensah', 'score' => 85],
    ['id' => '10000002', 'name' => 'Kofi Boateng', 'score' => 72],
    ['id' => '10000003', 'name' => 'Esi Appiah', 'score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-26'),
    new MarkdownExporter('Lab Scores', '2026-12-26'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Lab Scores', '2026-12-26');
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

