<?php
/**
 * Name: Elizabeth Dogbey
 * Student ID: 22457097
 * Question 4
 */
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return $this->toCsvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->toCsvLine($row);
    }

    private function toCsvLine(array $values): string
    {
        $cells = [];
        foreach ($values as $value) {
            $text = (string) $value;
            // Quote a value that contains a comma, a quote or a line break
            if (strpbrk($text, ",\"\r\n") !== false) {
                $text = '"' . str_replace('"', '""', $text) . '"';
            }
            $cells[] = $text;
        }
        return implode(',', $cells);
    }
}