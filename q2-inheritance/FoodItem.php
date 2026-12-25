<?php
// Name: Henry Obeng Junior
// Student ID: 22484497
// Question: Q2 - Inheritance (Campus Shop Products)

declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);

        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $expiryDate);
        if ($parsed === false || $parsed->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException('Expiry date must be a real date in Y-m-d format.');
        }
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Expires: ' . $this->expiryDate;
    }
}
