<?php

namespace App\Enums;

enum OrderSource: string
{
    case Internal = 'internal';
    case External = 'external';

    public function label(): string
    {
        return match ($this) {
            self::Internal => 'Internal',
            self::External => 'External',
        };
    }

    public function colour(): string
    {
        return match ($this) {
            self::Internal => 'blue',
            self::External => 'amber',
        };
    }
}
