<?php
// Jayden Baidoo, 22433427, Q2 (Inheritance)
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$expiredFood = new FoodItem('Milk', 12.50, 'FOOD-001', '2025-12-31');
$freshFood = new FoodItem('Rice', 25.00, 'FOOD-002', '2027-12-31');
$laptop = new ElectronicItem('Laptop', 2500.00, 'ELEC-001', 24);
$phone = new SmartPhone('SmartPhone', 1000.00, 'PHONE-001', 24, 128);

echo $expiredFood->getSummary(), PHP_EOL;
echo $freshFood->getSummary(), PHP_EOL;
echo $laptop->getSummary(), PHP_EOL;
echo $phone->getSummary(), PHP_EOL;

$today = '2026-12-28';
echo 'Expired food expired: ', $expiredFood->isExpired($today) ? 'Yes' : 'No', PHP_EOL;
echo 'Fresh food expired: ', $freshFood->isExpired($today) ? 'Yes' : 'No', PHP_EOL;

$phone->applyDiscount(10);
echo 'Phone after discount: ', $phone->getSummary(), PHP_EOL;

echo 'SmartPhone is a Product: ', $phone instanceof Product ? 'Yes' : 'No', PHP_EOL;
echo 'SmartPhone parent class: ', get_parent_class($phone), PHP_EOL;
