<?php

namespace App\Enums;

enum CompanyStatus: string
{
    case ACTIVE = 'active';
    case SUSPENDED = 'suspended';
    case TRIALING = 'trialing';
    case DEACTIVATED = 'deactivated';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Active',
            self::SUSPENDED => 'Suspended',
            self::TRIALING => 'On Trial',
            self::DEACTIVATED => 'Deactivated',
        };
    }
}
