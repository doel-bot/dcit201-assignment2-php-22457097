<?php
/**
 * Name: Elizabeth Dogbey
 * Student ID: 22457097
 * Question 2
 */
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25.00, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 180.00, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000.00, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

// A fixed date keeps the output the same every time the program runs
$today = '2026-12-28';
foreach ([$rice, $milk] as $food) {
    $status = $food->isExpired($today) ? 'expired' : 'not expired';
    echo "{$food->getSku()} on $today: $status\n";
}

$phone->applyDiscount(10);
echo "After 10% discount: {$phone->getSummary()}\n";
echo "New price: {$phone->getPrice()}\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Rejected: {$e->getMessage()}\n";
}

try {
    new FoodItem('Bread', 15.00, 'FD-003', '30-12-2026');
} catch (InvalidArgumentException $e) {
    echo "Rejected: {$e->getMessage()}\n";
}

echo 'Phone instanceof Product: ' . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class(get_parent_class($phone)) . "\n";