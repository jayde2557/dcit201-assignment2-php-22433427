<?php
// Jayden Baidoo, 22433427, Q3 (Polymorphism)
declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        'Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('1234567812345678'),
    new CashPayment(),
    new BankTransfer('GCB'),
];

$amount = 200.0;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount), PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo 'Total fees: GHS ', number_format($totalFees, 2), PHP_EOL;

try {
    new MobileMoney(Network::Telecel, '1234567890');
} catch (InvalidArgumentException $exception) {
    echo 'Invalid MobileMoney rejected: ', $exception->getMessage(), PHP_EOL;
}
