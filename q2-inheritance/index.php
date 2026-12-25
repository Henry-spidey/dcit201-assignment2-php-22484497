<?php
// Name: Henry Obeng Junior
// Student ID: 22484497
// Question: Q2 - Inheritance (Campus Shop Products)

declare(strict_types=1);

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-24';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 18.50, 'FD-002', '2026-11-30');
$charger = new ElectronicItem('USB-C Charger', 85.00, 'EL-010', 12);
$phone = new SmartPhone('Galaxy A15', 2500.00, 'SP-100', 24, 128);

echo "--- Summaries ---\n";
foreach ([$rice, $milk, $charger, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

echo "\n--- Expiry check (today is $today) ---\n";
echo $rice->getSummary() . ' -> ' . ($rice->isExpired($today) ? 'EXPIRED' : 'still good') . PHP_EOL;
echo $milk->getSummary() . ' -> ' . ($milk->isExpired($today) ? 'EXPIRED' : 'still good') . PHP_EOL;

echo "\n--- 10% discount on the phone (inherited applyDiscount) ---\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;

echo "\n--- Is a SmartPhone a Product? ---\n";
echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'true' : 'false') . PHP_EOL;
echo 'SmartPhone instanceof ElectronicItem: ' . ($phone instanceof ElectronicItem ? 'true' : 'false') . PHP_EOL;
echo 'get_parent_class(SmartPhone): ' . get_parent_class($phone) . PHP_EOL;
$chain = [get_class($phone)];
$class = get_class($phone);
while ($class = get_parent_class($class)) {
    $chain[] = $class;
}
echo 'Inheritance chain: ' . implode(' -> ', $chain) . PHP_EOL;

echo "\n--- Invalid discount ---\n";
try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
