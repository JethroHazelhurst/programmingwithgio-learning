<?php

declare(strict_types = 1);

namespace App\Services\Shipping;

class BillableWeightCalculatorService
{
    public function calculate(
        int $width,
        int $height,
        int $length,
        int $weight,
        int $dimDivisor
    ): int {
        match(true) {
            $width <= 0 || $width > 80 => throw new \InvalidArgumentException('Invalid package width'),
            $height <= 0 || $height > 70 => throw new \InvalidArgumentException('Invalid package height'),
            $length <= 0 || $length > 120 => throw new \InvalidArgumentException('Invalid package length'),
            $dimDivisor <= 0 => throw new \InvalidArgumentException('Invalid dim divisor'),
            default => true
        };

        $dimWeight = (int) round($width * $height * $length / $dimDivisor);

        return max($weight, $dimWeight);
    }
}