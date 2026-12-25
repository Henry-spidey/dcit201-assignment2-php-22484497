<?php
// Name: Henry Obeng Junior
// Student ID: 22484497
// Question: Q3 - Polymorphism (Checkout Payment Methods)

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
        $this->cardNumber = str_replace([' ', '-'], '', $cardNumber);
        if (!preg_match('/^\d{4,}\z/', $this->cardNumber)) {
            throw new InvalidArgumentException('Card number must contain at least 4 digits.');
        }
    }

    public function getName(): string
    {
        return 'Card ending ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
