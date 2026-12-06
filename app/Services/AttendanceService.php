<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Enums\DayOfWeek;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\ClassSchedule;
use App\Repositories\AttendanceRepositoryInterface;
use App\Repositories\ScheduleRepositoryInterface;
use App\Repositories\StudentRepositoryInterface;

class AttendanceService
{
    public function __construct(
        private AttendanceRepositoryInterface $attendanceRepository,
        private ScheduleRepositoryInterface $scheduleRepository,
        private StudentRepositoryInterface $studentRepository
    ) {
    }

    public function getTodaySessions(): array
    {
        return $this->attendanceRepository->getTodaySessions();
    }

    public function getActiveSessions(): array
    {
        return array_values(array_filter(
            $this->attendanceRepository->getTodaySessions(),
            fn (AttendanceSession $session): bool => $session->schedule !== null
                && $this->isScheduleActiveNow($session->schedule)
        ));
    }

    public function getTodaySessionsCount(): int
    {
        return $this->attendanceRepository->getTodaySessionsCount();
    }

    public function getTodayAttendanceStats(): array
    {
        return $this->attendanceRepository->getTodayAttendanceStats();
    }

    public function getRecentSessions(int $limit = 5): array
    {
        return $this->attendanceRepository->getRecentSessions($limit);
    }

    /**
     * @return ClassSchedule[]
     */
    public function getMatchingSchedulesForNow(): array
    {
        $today = DayOfWeek::today()->value;

        return array_values(array_filter(
            $this->scheduleRepository->getByDay($today),
            fn (ClassSchedule $schedule): bool => $this->isScheduleActiveNow($schedule)
        ));
    }

    public function isScheduleActiveNow(ClassSchedule $schedule): bool
    {
        if ($schedule->dayOfWeek->value !== DayOfWeek::today()->value) {
            return false;
        }

        $now = date('H:i:s');

        if ($schedule->startTime === '00:00') {
            return false;
        }

        return $schedule->startTime <= $now && $schedule->endTime >= $now;
    }

    public function findScheduleById(int $id): ?ClassSchedule
    {
        return $this->scheduleRepository->findById($id);
    }

    public function findSessionById(int $id): ?AttendanceSession
    {
        $session = $this->attendanceRepository->findSessionById($id);

        if ($session !== null) {
            $session->schedule = $this->scheduleRepository->findById($session->scheduleId);
        }

        return $session;
    }

    public function getSessionForSchedule(int $scheduleId, ?string $date = null): ?AttendanceSession
    {
        $date ??= date('Y-m-d');

        return $this->attendanceRepository->findSessionByScheduleAndDate($scheduleId, $date);
    }

    public function getOrCreateSessionForSchedule(int $scheduleId, ?string $date = null): AttendanceSession
    {
        $date ??= date('Y-m-d');

        $session = $this->attendanceRepository->findSessionByScheduleAndDate($scheduleId, $date);

        if ($session === null) {
            $session = $this->attendanceRepository->createSession($scheduleId, $date);
        }

        $session->schedule = $this->scheduleRepository->findById($scheduleId);

        return $session;
    }

    public function getActiveSessionForTracking(): ?AttendanceSession
    {
        $schedules = $this->getMatchingSchedulesForNow();

        if ($schedules === []) {
            return null;
        }

        return $this->getOrCreateSessionForSchedule($schedules[0]->id);
    }

    public function getAllStudents(): array
    {
        return $this->studentRepository->getAll();
    }

    public function findRecordsBySession(int $sessionId): array
    {
        return $this->attendanceRepository->findRecordsBySession($sessionId);
    }

    public function markAttendance(
        int $sessionId,
        int $studentId,
        AttendanceStatus $status,
        ?string $reason = null
    ): AttendanceRecord {
        $reason = $status->requiresReason() ? $reason : null;
        $existing = $this->attendanceRepository->findRecordBySessionAndStudent($sessionId, $studentId);

        if ($existing !== null) {
            $existing->update($status, $reason);
            $this->attendanceRepository->saveRecord($existing);

            return $existing;
        }

        $record = AttendanceRecord::create($sessionId, $studentId, $status, $reason);
        $this->attendanceRepository->saveRecord($record);

        return $record;
    }

    /**
     * @param array<int|string, string> $statuses
     * @param array<int|string, string> $reasons
     */
    public function recordAttendance(int $sessionId, array $statuses, array $reasons): void
    {
        $this->attendanceRepository->transaction(function () use ($sessionId, $statuses, $reasons): void {
            foreach ($statuses as $studentId => $statusValue) {
                $studentId = (int)$studentId;

                if ($studentId <= 0) {
                    continue;
                }

                $status = AttendanceStatus::tryFrom((string)$statusValue);

                if ($status === null) {
                    throw new \InvalidArgumentException('Invalid attendance status.');
                }

                $reason = trim((string)($reasons[$studentId] ?? ($reasons[(string)$studentId] ?? '')));

                if ($status->requiresReason() && $reason === '') {
                    throw new \InvalidArgumentException('A reason is required for permission.');
                }

                if (mb_strlen($reason) > 500) {
                    throw new \InvalidArgumentException('Reason must not exceed 500 characters.');
                }

                $this->markAttendance($sessionId, $studentId, $status, $reason);
            }
        });
    }

    public function getAttendanceHistory(
        string $date = '',
        ?int $studentId = null,
        ?int $subjectId = null,
        string $status = ''
    ): array {
        return $this->attendanceRepository->findRecords(
            $date !== '' ? $date : null,
            $studentId,
            $subjectId,
            $status !== '' ? $status : null
        );
    }
}
