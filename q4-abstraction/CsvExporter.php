<?php
// Name: Henry Obeng Junior
// Student ID: 22484497
// Question: Q4 - Abstraction (Report Exporters)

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
        return $this->toLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->toLine(array_values($row));
    }

    private function toLine(array $values): string
    {
        $cells = [];
        foreach ($values as $value) {
            $text = (string) $value;
            if (preg_match('/[",\r\n]/', $text)) {
                $text = '"' . str_replace('"', '""', $text) . '"';
            }
            $cells[] = $text;
        }
        return implode(',', $cells);
    }
}
