<?php
declare(strict_types=1);

/*
Name: Basky Somaila
Student ID: 22484674
Question 2: Inheritance
*/

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "=== CAMPUS SHOP PRODUCTS ===\n";
$rice = new FoodItem(
    "Jasmine Rice 5kg",
    120.0,
    "FD-001",
    "2026-01-01"
);

$milk = new FoodItem(
    "Fresh Milk",
    35.0,
    "FD-002",
    "2027-06-30"
);

$speaker = new ElectronicItem(
    "Bluetooth Speaker",
    500.0,
    "EL-001",
    12
);

$phone = new SmartPhone(
    "Samsung Galaxy A15",
    2500.0,
    "PH-001",
    12,
    128
);

// Print the four product summaries
echo "\n=== PRODUCT SUMMARIES ===\n";

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $speaker->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check food expiry dates
echo "\n=== EXPIRY CHECKS ===\n";

echo "Rice expired: ";
var_export($rice->isExpired("2026-12-26"));

echo "\nMilk expired: ";
var_export($milk->isExpired("2026-12-26"));

echo "\n";

// Apply a 10% discount to the smartphone
echo "\n=== SMARTPHONE DISCOUNT ===\n";

echo "Before Discount: " . $phone->getSummary() . "\n";

$phone->applyDiscount(10.0);

echo "After Discount: " . $phone->getSummary() . "\n";

// Test inheritance
echo "\n=== INHERITANCE TESTS ===\n";

echo "SmartPhone is a Product: ";
var_export($phone instanceof Product);

echo "\nDirect Parent Class: " . get_parent_class($phone) . "\n";