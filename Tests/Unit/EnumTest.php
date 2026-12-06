<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\AttendanceStatus;
use App\Enums\DayOfWeek;
use PHPUnit\Framework\TestCase;

final class EnumTest extends TestCase
{
    public function testAttendanceStatusValues(): void
    {
        self::assertSame(['present', 'absent', 'permission'], AttendanceStatus::values());
    }

    public function testAttendanceStatusLabels(): void
    {
        self::assertSame('Present', AttendanceStatus::PRESENT->label());
        self::assertSame('Absent', AttendanceStatus::ABSENT->label());
        self::assertSame('Permission', AttendanceStatus::PERMISSION->label());
    }

    public function testAttendanceStatusRequiresReason(): void
    {
        self::assertFalse(AttendanceStatus::PRESENT->requiresReason());
        self::assertFalse(AttendanceStatus::ABSENT->requiresReason());
        self::assertTrue(AttendanceStatus::PERMISSION->requiresReason());
    }

    public function testAttendanceStatusTryFrom(): void
    {
        self::assertSame(AttendanceStatus::PRESENT, AttendanceStatus::tryFrom('present'));
        self::assertNull(AttendanceStatus::tryFrom('unknown'));
    }

    public function testDayOfWeekMappings(): void
    {
        self::assertSame(DayOfWeek::MONDAY, DayOfWeek::fromInt(1));
        self::assertSame(DayOfWeek::SUNDAY, DayOfWeek::fromInt(0));
        self::assertSame(DayOfWeek::SUNDAY, DayOfWeek::fromInt(7));
        self::assertSame(DayOfWeek::MONDAY, DayOfWeek::fromName('monday'));
        self::assertNull(DayOfWeek::fromName('Funday'));
    }

    public function testDayOfWeekHasSevenDays(): void
    {
        self::assertCount(7, DayOfWeek::values());
    }
}
