<?php
// Name: Henry Obeng Junior
// Student ID: 22484497
// Question: Q3 - Polymorphism (Checkout Payment Methods)

declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.0;

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111 1111 1111 1234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

echo "--- Checkout for GHS 200 ---\n";
$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

printf("\nTotal of all fees: GHS %.2f\n", $totalFees);

echo "\n--- Invalid mobile money number ---\n";
try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    new MobileMoney(Network::AirtelTigo, '5412345678');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
