<?php
// Name: Henry Obeng Junior
// Student ID: 22484497
// Question: Q4 - Abstraction (Report Exporters)

declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
