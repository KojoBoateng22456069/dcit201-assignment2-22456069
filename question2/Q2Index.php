<?php
// Name: Kojo Adofo Boateng | Student ID: 22456069 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-08-30');
$milk = new FoodItem('Fresh Milk 1L', 18, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 250, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'EL-002', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = '2026-12-27'; // fixed date so the output does not change
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ' expired: ' . ($food->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
}

$phone->applyDiscount(10);
echo 'After 10% off: ' . $phone->getSummary() . PHP_EOL;

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo 'Rejected: ' . $e->getMessage() . PHP_EOL;
}

echo 'Phone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
$parent = get_parent_class($phone);
echo 'Parent of SmartPhone: ' . $parent . PHP_EOL;
echo 'Parent of ' . $parent . ': ' . get_parent_class($parent) . PHP_EOL;
