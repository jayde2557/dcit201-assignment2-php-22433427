<?php
// Jayden Baidoo, 22433427, Q3 (Polymorphism)

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
