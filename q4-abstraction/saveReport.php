<?php
// Name: Henry Obeng Junior
// Student ID: 22484497
// Question: Q4 - Abstraction (Report Exporters)

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!preg_match('/^[A-Za-z0-9._-]+\z/', $basename)) {
        throw new InvalidArgumentException('Basename may only contain letters, digits, dots, dashes and underscores.');
    }

    if (!is_dir('output') && !mkdir('output', 0777, true) && !is_dir('output')) {
        throw new RuntimeException('Could not create the output folder.');
    }

    $path = 'output/' . $basename . '.' . $e->getFileExtension();
    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException('Could not write ' . $path);
    }

    return $path;
}
