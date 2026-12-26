<?php
declare(strict_types=1);
// Name: DZIMABI RUBY
// Student ID: 22481188
// Question 4

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $separator = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n" . $this->formatRow($separator);
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        // the blank line keeps the footer out of the table
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
