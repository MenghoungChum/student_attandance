<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;

interface AttendanceRepositoryInterface
{
    public function findSessionById(int $id): ?AttendanceSession;
    public function findSessionByScheduleAndDate(int $scheduleId, string $date): ?AttendanceSession;
    public function createSession(int $scheduleId, string $date): AttendanceSession;
    public function getTodaySessions(): array;
    public function getRecentSessions(int $limit = 5): array;
    public function getTodaySessionsCount(): int;
    public function getTodayAttendanceStats(): array;

    public function findRecordBySessionAndStudent(int $sessionId, int $studentId): ?AttendanceRecord;
    public function findRecordsBySession(int $sessionId): array;
    public function findRecordsByStudent(int $studentId): array;
    public function findRecordsByDate(string $date): array;
    public function findRecordsBySubject(int $subjectId): array;
    public function findRecordsByStatus(string $status): array;
    public function findRecords(?string $date = null, ?int $studentId = null, ?int $subjectId = null, ?string $status = null): array;
    public function findRecentRecords(int $limit = 20): array;
    public function saveRecord(AttendanceRecord $record): void;
    public function getAttendanceStatsByStudent(int $studentId): array;
    public function getAttendanceStatsBySubject(int $subjectId): array;
    public function transaction(callable $callback): mixed;
}
