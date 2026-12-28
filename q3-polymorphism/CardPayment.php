<?php
// Jayden Baidoo, 22433427, Q3 (Polymorphism)

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

final class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber) {}

    public function getName(): string
    {
        $lastFour = substr($this->cardNumber, -4);
        return "Card ending {$lastFour}";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
