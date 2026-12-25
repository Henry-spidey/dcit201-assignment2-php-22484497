<?php
// Name: Henry Obeng Junior
// Student ID: 22484497
// Question: Q3 - Polymorphism (Checkout Payment Methods)

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
