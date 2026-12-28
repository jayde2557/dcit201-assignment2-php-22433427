<?php
// Jayden Baidoo, 22433427, Q3 (Polymorphism)

declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

final class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/\A0[0-9]{9}\z/', $this->phone)) {
            throw new InvalidArgumentException(
                'Phone number must contain exactly 10 digits starting with 0.'
            );
        }
    }

    public function getName(): string
    {
        return $this->network->value . ' Mobile Money';
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
