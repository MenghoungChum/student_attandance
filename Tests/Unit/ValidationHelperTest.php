<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Helpers\ValidationHelper;
use PHPUnit\Framework\TestCase;

final class ValidationHelperTest extends TestCase
{
    public function testStudentValidationRequiresName(): void
    {
        $errors = ValidationHelper::validateStudent(['student_name' => '   ']);

        self::assertArrayHasKey('student_name', $errors);
    }

    public function testStudentValidationRejectsInvalidCharacters(): void
    {
        $errors = ValidationHelper::validateStudent(['student_name' => 'John123']);

        self::assertArrayHasKey('student_name', $errors);
    }

    public function testStudentValidationAcceptsValidName(): void
    {
        $errors = ValidationHelper::validateStudent(['student_name' => "John O'Brien-Smith"]);

        self::assertSame([], $errors);
    }

    public function testSubjectValidationAcceptsLowercaseCodeAsUppercase(): void
    {
        $errors = ValidationHelper::validateSubject([
            'subject_name' => 'Mathematics',
            'subject_code' => 'math101',
        ]);

        self::assertSame([], $errors);
    }

    public function testSubjectValidationRejectsInvalidCode(): void
    {
        $errors = ValidationHelper::validateSubject([
            'subject_name' => 'Mathematics',
            'subject_code' => 'MATH 101',
        ]);

        self::assertArrayHasKey('subject_code', $errors);
    }

    public function testScheduleValidationRejectsEndBeforeStart(): void
    {
        $errors = ValidationHelper::validateSchedule([
            'subject_id' => 1,
            'day_of_week' => 'Monday',
            'start_time' => '10:00',
            'end_time' => '09:00',
        ]);

        self::assertArrayHasKey('end_time', $errors);
    }

    public function testScheduleValidationRejectsInvalidDay(): void
    {
        $errors = ValidationHelper::validateSchedule([
            'subject_id' => 1,
            'day_of_week' => 'Funday',
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]);

        self::assertArrayHasKey('day_of_week', $errors);
    }

    public function testAttendanceValidationAllowsAbsentWithoutReason(): void
    {
        $errors = ValidationHelper::validateAttendance([
            'session_id' => 1,
            'student_id' => 1,
            'status' => 'absent',
            'reason' => '',
        ]);

        self::assertSame([], $errors);
    }

    public function testAttendanceValidationRequiresReasonForPermission(): void
    {
        $errors = ValidationHelper::validateAttendance([
            'session_id' => 1,
            'student_id' => 1,
            'status' => 'permission',
            'reason' => '',
        ]);

        self::assertArrayHasKey('reason', $errors);
    }

    public function testAttendanceValidationAllowsPresentWithoutReason(): void
    {
        $errors = ValidationHelper::validateAttendance([
            'session_id' => 1,
            'student_id' => 1,
            'status' => 'present',
            'reason' => '',
        ]);

        self::assertSame([], $errors);
    }
}
