<?php

namespace App\Enums;

enum PeriodPriority: int
{
    case Odd = 1;
    case Even = 2;
    case Short = 3;

    public static function fromString(string $period): ?self
    {
        return match ($period) {
            'Odd' => self::Odd,
            'Even' => self::Even,
            'Short' => self::Short,
            default => null, // Return null if the period is invalid
        };
    }
}
