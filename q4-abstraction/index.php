<?php
// Name: Henry Obeng Junior
// Student ID: 22484497
// Question: Q4 - Abstraction (Report Exporters)

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

chdir(__DIR__);

$rows = [
    ['Student' => 'Ama Mensah', 'Course' => 'DCIT 201', 'Score' => 85],
    ['Student' => 'Kofi Boateng', 'Course' => 'DCIT 201', 'Score' => 72.5],
    ['Student' => 'Owusu, Esi', 'Course' => 'DCIT 201', 'Score' => 64],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-24');
$markdown = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-24');

echo "--- CSV export ---\n";
echo $csv->export($rows);

echo "\n--- Markdown export ---\n";
echo $markdown->export($rows);

echo "\n--- Saving files ---\n";
echo 'Saved: ' . saveReport($csv, $rows, 'lab-scores') . PHP_EOL;
echo 'Saved: ' . saveReport($markdown, $rows, 'lab-scores') . PHP_EOL;

echo "\n--- Abstract class cannot be instantiated ---\n";
try {
    $report = new ReportExporter('Test', '2026-12-24');
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
