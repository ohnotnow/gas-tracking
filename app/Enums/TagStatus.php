<?php

namespace App\Enums;

enum TagStatus: string
{
    case Available = 'available';
    case InUse = 'in_use';
    case Retired = 'retired';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Available',
            self::InUse => 'In Use',
            self::Retired => 'Retired',
        };
    }

    public function colour(): string
    {
        return match ($this) {
            self::Available => 'green',
            self::InUse => 'sky',
            self::Retired => 'zinc',
        };
    }
}
