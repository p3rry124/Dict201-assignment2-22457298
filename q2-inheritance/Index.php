<?php
declare(strict_types=1);

require_once 'FoodItem.php';
require_once 'SmartPhone.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 18.50, "FD-002", "2026-01-10");
$charger = new ElectronicItem("USB Charger", 75.00, "EL-001", 12);
$phone = new SmartPhone("Galaxy A15", 2500.00, "SP-001", 24, 128);

echo "--- Summaries ---\n";
foreach ([$rice, $milk, $charger, $phone] as $item) {
    echo $item->getSummary() . "\n";
}

$today = "2026-12-28";
echo "\n--- Expiry check (today = $today) ---\n";
echo "Rice expired? " . ($rice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Milk expired? " . ($milk->isExpired($today) ? "Yes" : "No") . "\n";

echo "\n--- Discount on the phone (10%) ---\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";
echo "Price now: GHS " . number_format($phone->getPrice(), 2) . "\n";

echo "\n--- Is a SmartPhone a Product? ---\n";
var_dump($phone instanceof Product);
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class('ElectronicItem') . "\n";

echo "\n--- protected vs private ---\n";
echo "SmartPhone can use \$this->name: " . $phone->showName() . "\n";
echo "SmartPhone using \$this->sku: ";
var_dump($phone->tryShowSku());
