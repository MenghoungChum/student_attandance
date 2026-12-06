<?php

declare(strict_types=1);

namespace App\Helpers;

class ValidationHelper
{
    public static function validateStudent(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        $studentName = trim($data['student_name'] ?? '');

        if ($studentName === '') {
            $errors['student_name'] = 'Student name is required';
        } elseif (strlen($studentName) > 150) {
            $errors['student_name'] = 'Student name must not exceed 150 characters';
        } elseif (!preg_match('/^[a-zA-Z\s\-\'\.]+$/', $studentName)) {
            $errors['student_name'] = 'Student name contains invalid characters';
        }

        return $errors;
    }

    public static function validateSubject(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        $subjectName = trim($data['subject_name'] ?? '');
        $subjectCode = trim(strtoupper($data['subject_code'] ?? ''));

        if ($subjectName === '') {
            $errors['subject_name'] = 'Subject name is required';
        } elseif (strlen($subjectName) > 150) {
            $errors['subject_name'] = 'Subject name must not exceed 150 characters';
        }

        if ($subjectCode === '') {
            $errors['subject_code'] = 'Subject code is required';
        } elseif (strlen($subjectCode) > 30) {
            $errors['subject_code'] = 'Subject code must not exceed 30 characters';
        } elseif (!preg_match('/^[A-Z0-9\-]+$/', $subjectCode)) {
            $errors['subject_code'] = 'Subject code can only contain uppercase letters, numbers, and hyphens';
        }

        return $errors;
    }

    public static function validateSchedule(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        $subjectId = (int)($data['subject_id'] ?? 0);
        $dayOfWeek = $data['day_of_week'] ?? '';
        $startTime = $data['start_time'] ?? '';
        $endTime = $data['end_time'] ?? '';
        $room = trim($data['room'] ?? '');

        if ($subjectId <= 0) {
            $errors['subject_id'] = 'Subject is required';
        }

        $validDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        if (!in_array($dayOfWeek, $validDays, true)) {
            $errors['day_of_week'] = 'Invalid day of week';
        }

        if ($startTime === '') {
            $errors['start_time'] = 'Start time is required';
        } elseif (!preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $startTime)) {
            $errors['start_time'] = 'Invalid start time format (HH:MM)';
        } elseif ($startTime === '00:00') {
            $errors['start_time'] = 'Start time 00:00 is reserved for all-day schedules';
        }

        if ($endTime === '') {
            $errors['end_time'] = 'End time is required';
        } elseif (!preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $endTime)) {
            $errors['end_time'] = 'Invalid end time format (HH:MM)';
        } elseif ($endTime === '00:00') {
            $errors['end_time'] = 'End time 00:00 is reserved for all-day schedules';
        }

        if ($startTime !== '' && $endTime !== '' && $startTime >= $endTime) {
            $errors['end_time'] = 'End time must be after start time';
        }

        if ($room !== '' && strlen($room) > 50) {
            $errors['room'] = 'Room must not exceed 50 characters';
        }

        return $errors;
    }

    public static function validateAttendance(array $data): array
    {
        $errors = [];

        $sessionId = (int)($data['session_id'] ?? 0);
        $studentId = (int)($data['student_id'] ?? 0);
        $status = $data['status'] ?? '';
        $reason = trim($data['reason'] ?? '');

        if ($sessionId <= 0) {
            $errors['session_id'] = 'Session is required';
        }

        if ($studentId <= 0) {
            $errors['student_id'] = 'Student is required';
        }

        $validStatuses = ['present', 'absent', 'permission'];
        if (!in_array($status, $validStatuses, true)) {
            $errors['status'] = 'Invalid attendance status';
        }

        if ($status === 'permission' && $reason === '') {
            $errors['reason'] = 'Reason is required for permission status';
        }

        if ($reason !== '' && strlen($reason) > 500) {
            $errors['reason'] = 'Reason must not exceed 500 characters';
        }

        return $errors;
    }

    public static function sanitize(string $input): string
    {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
}
