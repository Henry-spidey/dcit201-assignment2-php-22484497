<?php
// Name: Henry Obeng Junior
// Student ID: 22484497
// Question: Q4 - Abstraction (Report Exporters)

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

        return '# ' . $this->title . "\n\n"
            . $this->toLine($columns) . "\n"
            . $this->toLine($separator);
    }

    protected function formatRow(array $row): string
    {
        return $this->toLine(array_values($row));
    }

    protected function formatFooter(int $count): string
    {
        return "\n*" . parent::formatFooter($count) . '*';
    }

    private function toLine(array $values): string
    {
        $cells = array_map(
            fn($value) => str_replace('|', '\|', (string) $value),
            $values
        );
        return '| ' . implode(' | ', $cells) . ' |';
    }
}
