<?php
// Name: Prince Adonu | Student ID: 22481545 | Question 3
declare(strict_types=1);

require __DIR__ . '/Payment.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200) . PHP_EOL;
    $totalFees += $method->getFee(200);
}
echo 'Total fees: GHS ' . number_format($totalFees, 2) . PHP_EOL;   // 10.50

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}