<?php
declare(strict_types=1);// Q3 | ChatGPT study example for Nana Antwi Gyasi (22492029)

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::MTN, '0240000000'),
    new CardPayment('0000000000004242'),
    new CashPayment(),
    new BankTransfer('Campus Bank'),
];

$amount = 200.00;
$totalFees = 0.00;
foreach ($methods as $method) {
    echo checkout($method, $amount), PHP_EOL;
    $totalFees += $method->getFee($amount);
}
printf('Total fees = GHS %.2f' . PHP_EOL, $totalFees);

try {
    new MobileMoney(Network::Telecel, '1234567890');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage(), PHP_EOL;
}
