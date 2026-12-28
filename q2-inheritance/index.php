<?php
declare(strict_types=1);

// Name: [Edwin Kwabena Dwamena]
// Student ID: [22454783]
// Question 1: Encapsulation

require_once __DIR__ . "/FoodItem.php";
require_once __DIR__ . "/ElectronicItem.php";
require_once __DIR__ . "/SmartPhone.php";

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-12-20");
$milk = new FoodItem("Fresh Milk", 25.00, "FD-002", "2027-06-30");

// Create an electronic item
$television = new ElectronicItem("Samsung TV", 2500.00, "EL-001", 24);


$phone = new SmartPhone("Samsung Galaxy A55", 3500.00, "PH-001", 12, 256);


echo "PRODUCT SUMMARIES\n";

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $television->getSummary() . "\n";
echo $phone->getSummary() . "\n";


echo "\nEXPIRY CHECKS\n";

echo "Rice expired: " . ($rice->isExpired("2026-12-28") ? "Yes" : "No") . "\n";

echo "Milk expired: " . ($milk->isExpired("2026-12-28") ? "Yes" : "No") . "\n";


echo "\nSMARTPHONE DISCOUNT\n";

$phone->applyDiscount(10);

echo $phone->getSummary() . "\n";


echo "\nINHERITANCE CHECKS\n";

echo "Is smartphone a Product? ";

echo ($phone instanceof Product) ? "Yes" : "No";

echo "\n";

echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";