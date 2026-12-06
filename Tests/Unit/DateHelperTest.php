<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Helpers\DateHelper;
use PHPUnit\Framework\TestCase;

final class DateHelperTest extends TestCase
{
    public function testFormat(): void
    {
        self::assertSame('2024-03-05', DateHelper::format('2024-03-05 10:00:00'));
    }

    public function testFormatReturnsInputOnInvalidDate(): void
    {
        self::assertSame('not-a-date', DateHelper::format('not-a-date'));
    }

    public function testFormatTime(): void
    {
        self::assertSame('09:30', DateHelper::formatTime('09:30:00'));
        self::assertSame('09:30', DateHelper::formatTime('09:30'));
    }

    public function testToday(): void
    {
        self::assertSame(date('Y-m-d'), DateHelper::today());
    }

    public function testDayName(): void
    {
        self::assertSame('Monday', DateHelper::dayName('2024-03-04'));
    }

    public function testIsToday(): void
    {
        self::assertTrue(DateHelper::isToday(date('Y-m-d')));
        self::assertFalse(DateHelper::isToday('2000-01-01'));
    }
}
