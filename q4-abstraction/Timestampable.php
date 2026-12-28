<?php
// Jayden Baidoo, 22433427, Q4 (Abstraction)
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}