<?php
declare(strict_types=1);

/*
Name: Basky Somaila
Student ID: 22484674
Question 3: Polymorphism
*/

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Payment Method: " . $method->getName() . "\n" .
           "Amount: GHS " . number_format($amount, 2) . "\n" .
           "Fee: GHS " . number_format($fee, 2) . "\n" .
           "Total: GHS " . number_format($total, 2) . "\n";
}
echo "=== CHECKOUT PAYMENT TEST ===\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.0;
$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, $amount);
    echo "------------------------\n";

    $totalFees += $payment->getFee($amount);
}

echo "Total Fees: GHS " . number_format($totalFees, 2) . "\n";

echo "\n=== INVALID PHONE TEST ===\n";

try {
    $invalid = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Invalid Phone Rejected: " . $e->getMessage() . "\n";
}