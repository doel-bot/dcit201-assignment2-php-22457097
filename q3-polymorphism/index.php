<?php
/**
 * Name: Elizabeth Dogbey
 * Student ID: 22457097
 * Question 3
 */
declare(strict_types=1);

require_once __DIR__ . '/checkout.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

printf("Total fees: GHS %.2f\n", $totalFees);

foreach (['12345', '1241234567', '02412345678'] as $badNumber) {
    try {
        new MobileMoney(Network::Telecel, $badNumber);
    } catch (InvalidArgumentException $e) {
        echo "Rejected $badNumber: {$e->getMessage()}\n";
    }
}