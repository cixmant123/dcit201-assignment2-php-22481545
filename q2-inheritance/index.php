<?php
// Name: Prince Adonu | Student ID: 22481545 | Question 2
declare(strict_types=1);

require __DIR__ . '/Product.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 18, 'FD-002', '2026-10-01');
$tv = new ElectronicItem('LED TV', 3200, 'EL-001', 24);
$phone = new SmartPhone('Galaxy A15', 2500, 'PH-001', 12, 128);

foreach ([$rice, $milk, $tv, $phone] as $item) {
    echo $item->getSummary() . PHP_EOL;
}

var_dump($rice->isExpired('2026-12-28'));   // false
var_dump($milk->isExpired('2026-12-28'));   // true

$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;        // price is now 2,250.00

var_dump($phone instanceof Product);        // true
echo get_parent_class($phone) . PHP_EOL;              // ElectronicItem
echo get_parent_class(ElectronicItem::class) . PHP_EOL; // Product