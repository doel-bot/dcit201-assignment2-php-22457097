<?php
/**
 * Name: Elizabeth Dogbey
 * Student ID: 22457097
 * Question 4
 */
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

// Makes sure the output folder is created inside q4-abstraction
chdir(__DIR__);

$rows = [
    ['ID' => '12345678', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '23456789', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '34567890', 'Name' => 'Esi Owusu', 'Score' => 64],
];

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', '2026-12-28'),
    new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Test', '2026-12-28');
} catch (Error $e) {
    echo "Rejected: {$e->getMessage()}\n";
}