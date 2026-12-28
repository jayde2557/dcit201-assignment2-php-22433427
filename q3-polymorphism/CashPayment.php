<?php
// Jayden Baidoo, 22433427, Q3 (Polymorphism)

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

final class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
