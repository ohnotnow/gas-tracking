<?php

namespace App\Enums;

enum CustomerSource: string
{
    case Chemistry = 'chemistry';
    case External = 'external';

    public function label(): string
    {
        return match ($this) {
            self::Chemistry => 'Chemistry',
            self::External => 'External',
        };
    }

    public function colour(): string
    {
        return match ($this) {
            self::Chemistry => 'blue',
            self::External => 'amber',
        };
    }
}
