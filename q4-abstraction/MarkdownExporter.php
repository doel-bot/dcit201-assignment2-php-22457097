<?php
/**
 * Name: Elizabeth Dogbey
 * Student ID: 22457097
 * Question 4
 */
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $separator = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n"
            . $this->toTableLine($columns) . "\n"
            . $this->toTableLine($separator);
    }

    protected function formatRow(array $row): string
    {
        return $this->toTableLine($row);
    }

    protected function formatFooter(int $count): string
    {
        // The blank line stops the footer from becoming part of the table
        return "\n" . parent::formatFooter($count);
    }

    private function toTableLine(array $values): string
    {
        $cells = [];
        foreach ($values as $value) {
            $cells[] = str_replace('|', '\|', (string) $value);
        }
        return '| ' . implode(' | ', $cells) . ' |';
    }
}