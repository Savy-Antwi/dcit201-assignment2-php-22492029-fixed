<?php
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/Network.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone)
    {
        if (!preg_match('/^0[0-9]{9}$/D', $phone)) {
            throw new InvalidArgumentException('A phone number must have 10 digits starting with 0.');
        }
    }

    public function getName(): string
    {
        return $this->network->value . ' Mobile Money';
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }
}
