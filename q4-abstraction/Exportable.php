<?php
// Name: Henry Obeng Junior
// Student ID: 22484497
// Question: Q4 - Abstraction (Report Exporters)

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
