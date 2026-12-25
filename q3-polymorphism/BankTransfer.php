<?php
// Name: Henry Obeng Junior
// Student ID: 22484497
// Question: Q3 - Polymorphism (Checkout Payment Methods)

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return 'Bank Transfer (' . $this->bankName . ')';
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
