<?php

declare(strict_types=1);

namespace App\Enums;

enum AttendanceStatus: string
{
    case PRESENT = 'present';
    case ABSENT = 'absent';
    case PERMISSION = 'permission';

    public function label(): string
    {
        return match ($this) {
            self::PRESENT => 'Present',
            self::ABSENT => 'Absent',
            self::PERMISSION => 'Permission',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::PRESENT => 'badge-success',
            self::ABSENT => 'badge-danger',
            self::PERMISSION => 'badge-warning',
        };
    }

    public function requiresReason(): bool
    {
        return $this === self::PERMISSION;
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
