<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\AttendanceStatus;
use App\Enums\DayOfWeek;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\ClassSchedule;
use App\Models\Student;
use App\Models\Subject;
use DateTimeImmutable;
use PDO;

class AttendanceRepository implements AttendanceRepositoryInterface
{
    public function __construct(private PDO $db)
    {
    }

    public function findSessionById(int $id): ?AttendanceSession
    {
        $stmt = $this->db->prepare('SELECT * FROM attendance_sessions WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? $this->hydrateSession($row) : null;
    }

    public function findSessionByScheduleAndDate(int $scheduleId, string $date): ?AttendanceSession
    {
        $stmt = $this->db->prepare('SELECT * FROM attendance_sessions WHERE schedule_id = ? AND attendance_date = ?');
        $stmt->execute([$scheduleId, $date]);
        $row = $stmt->fetch();

        return $row ? $this->hydrateSession($row) : null;
    }

    public function createSession(int $scheduleId, string $date): AttendanceSession
    {
        $stmt = $this->db->prepare('INSERT INTO attendance_sessions (schedule_id, attendance_date, created_at) VALUES (?, ?, NOW())');
        $stmt->execute([$scheduleId, $date]);

        return new AttendanceSession((int)$this->db->lastInsertId(), $scheduleId, $date, new DateTimeImmutable());
    }

    public function getTodaySessions(): array
    {
        $sql = $this->sessionSelect() . ' WHERE ass.attendance_date = ? ORDER BY cs.start_time ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([date('Y-m-d')]);

        return $this->hydrateSessions($stmt);
    }

    public function getRecentSessions(int $limit = 5): array
    {
        $sql = $this->sessionSelect() . ' ORDER BY ass.attendance_date DESC, cs.start_time ASC LIMIT ' . (int)$limit;
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $this->hydrateSessions($stmt);
    }

    public function getTodaySessionsCount(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM attendance_sessions WHERE attendance_date = ?');
        $stmt->execute([date('Y-m-d')]);

        return (int)$stmt->fetchColumn();
    }

    public function getTodayAttendanceStats(): array
    {
        $stmt = $this->db->prepare(
            'SELECT ar.status, COUNT(*) AS count
             FROM attendance_records ar
             JOIN attendance_sessions ass ON ar.session_id = ass.id
             WHERE ass.attendance_date = ?
             GROUP BY ar.status'
        );
        $stmt->execute([date('Y-m-d')]);

        $stats = ['present' => 0, 'absent' => 0, 'permission' => 0];
        while ($row = $stmt->fetch()) {
            $stats[$row['status']] = (int)$row['count'];
        }

        return $stats;
    }

    public function findRecordBySessionAndStudent(int $sessionId, int $studentId): ?AttendanceRecord
    {
        $stmt = $this->db->prepare('SELECT * FROM attendance_records WHERE session_id = ? AND student_id = ?');
        $stmt->execute([$sessionId, $studentId]);
        $row = $stmt->fetch();

        return $row ? $this->hydrateRecord($row) : null;
    }

    public function findRecordsBySession(int $sessionId): array
    {
        return $this->findRecords(null, null, null, null, $sessionId);
    }

    public function findRecordsByStudent(int $studentId): array
    {
        return $this->findRecords(null, $studentId);
    }

    public function findRecordsByDate(string $date): array
    {
        return $this->findRecords($date);
    }

    public function findRecordsBySubject(int $subjectId): array
    {
        return $this->findRecords(null, null, $subjectId);
    }

    public function findRecordsByStatus(string $status): array
    {
        return $this->findRecords(null, null, null, $status);
    }

    public function findRecords(
        ?string $date = null,
        ?int $studentId = null,
        ?int $subjectId = null,
        ?string $status = null,
        ?int $sessionId = null
    ): array {
        $sql = $this->recordSelect();
        $where = [];
        $params = [];

        if ($date !== null && $date !== '') {
            $where[] = 'ass.attendance_date = ?';
            $params[] = $date;
        }

        if ($studentId !== null && $studentId > 0) {
            $where[] = 'ar.student_id = ?';
            $params[] = $studentId;
        }

        if ($subjectId !== null && $subjectId > 0) {
            $where[] = 'cs.subject_id = ?';
            $params[] = $subjectId;
        }

        if ($status !== null && $status !== '') {
            $where[] = 'ar.status = ?';
            $params[] = $status;
        }

        if ($sessionId !== null && $sessionId > 0) {
            $where[] = 'ar.session_id = ?';
            $params[] = $sessionId;
        }

        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY ass.attendance_date DESC, cs.start_time ASC, s.student_name ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        $records = [];
        while ($row = $stmt->fetch()) {
            $records[] = $this->hydrateRecordFull($row);
        }

        return $records;
    }

    public function findRecentRecords(int $limit = 20): array
    {
        $sql = $this->recordSelect() . ' ORDER BY ar.created_at DESC, ar.id DESC LIMIT ' . (int)$limit;
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        $records = [];
        while ($row = $stmt->fetch()) {
            $records[] = $this->hydrateRecordFull($row);
        }

        return $records;
    }

    public function saveRecord(AttendanceRecord $record): void
    {
        if ($record->id === null) {
            $stmt = $this->db->prepare(
                'INSERT INTO attendance_records (session_id, student_id, status, reason, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $record->sessionId,
                $record->studentId,
                $record->status->value,
                $record->reason,
                $record->createdAt->format('Y-m-d H:i:s'),
                $record->updatedAt->format('Y-m-d H:i:s'),
            ]);
            $record->id = (int)$this->db->lastInsertId();
        } else {
            $stmt = $this->db->prepare('UPDATE attendance_records SET status = ?, reason = ?, updated_at = ? WHERE id = ?');
            $stmt->execute([
                $record->status->value,
                $record->reason,
                (new DateTimeImmutable())->format('Y-m-d H:i:s'),
                $record->id,
            ]);
        }
    }

    public function getAttendanceStatsByStudent(int $studentId): array
    {
        $stmt = $this->db->prepare(
            'SELECT sub.subject_name, sub.subject_code, COUNT(ar.id) AS total_sessions,
                    SUM(CASE WHEN ar.status = "present" THEN 1 ELSE 0 END) AS present_count,
                    SUM(CASE WHEN ar.status = "absent" THEN 1 ELSE 0 END) AS absent_count,
                    SUM(CASE WHEN ar.status = "permission" THEN 1 ELSE 0 END) AS permission_count
             FROM attendance_records ar
             JOIN attendance_sessions ass ON ar.session_id = ass.id
             JOIN class_schedules cs ON ass.schedule_id = cs.id
             JOIN subjects sub ON cs.subject_id = sub.id
             WHERE ar.student_id = ?
             GROUP BY sub.id
             ORDER BY sub.subject_name ASC'
        );
        $stmt->execute([$studentId]);

        $stats = [];
        while ($row = $stmt->fetch()) {
            $stats[] = [
                'subject_name' => $row['subject_name'],
                'subject_code' => $row['subject_code'],
                'total_sessions' => (int)$row['total_sessions'],
                'present_count' => (int)$row['present_count'],
                'absent_count' => (int)$row['absent_count'],
                'permission_count' => (int)$row['permission_count'],
            ];
        }

        return $stats;
    }

    public function getAttendanceStatsBySubject(int $subjectId): array
    {
        $stmt = $this->db->prepare(
            'SELECT s.student_name, COUNT(ar.id) AS total_sessions,
                    SUM(CASE WHEN ar.status = "present" THEN 1 ELSE 0 END) AS present_count,
                    SUM(CASE WHEN ar.status = "absent" THEN 1 ELSE 0 END) AS absent_count,
                    SUM(CASE WHEN ar.status = "permission" THEN 1 ELSE 0 END) AS permission_count
             FROM attendance_records ar
             JOIN attendance_sessions ass ON ar.session_id = ass.id
             JOIN class_schedules cs ON ass.schedule_id = cs.id
             JOIN students s ON ar.student_id = s.id
             WHERE cs.subject_id = ?
             GROUP BY s.id
             ORDER BY s.student_name ASC'
        );
        $stmt->execute([$subjectId]);

        $stats = [];
        while ($row = $stmt->fetch()) {
            $stats[] = [
                'student_name' => $row['student_name'],
                'total_sessions' => (int)$row['total_sessions'],
                'present_count' => (int)$row['present_count'],
                'absent_count' => (int)$row['absent_count'],
                'permission_count' => (int)$row['permission_count'],
            ];
        }

        return $stats;
    }

    public function transaction(callable $callback): mixed
    {
        $this->db->beginTransaction();

        try {
            $result = $callback();
            $this->db->commit();

            return $result;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    private function sessionSelect(): string
    {
        return 'SELECT ass.id AS session_id, ass.schedule_id AS schedule_id,
                       ass.attendance_date AS attendance_date, ass.created_at AS session_created_at,
                       cs.id AS schedule_row_id, cs.subject_id AS subject_id, cs.day_of_week AS day_of_week,
                       cs.start_time AS start_time, cs.end_time AS end_time, cs.room AS room,
                       cs.created_at AS schedule_created_at, cs.updated_at AS schedule_updated_at,
                       sub.subject_name AS subject_name, sub.subject_code AS subject_code
                FROM attendance_sessions ass
                JOIN class_schedules cs ON ass.schedule_id = cs.id
                JOIN subjects sub ON cs.subject_id = sub.id';
    }

    private function recordSelect(): string
    {
        return 'SELECT ar.id AS record_id, ar.session_id AS session_id, ar.student_id AS student_id,
                       ar.status AS status, ar.reason AS reason,
                       ar.created_at AS record_created_at, ar.updated_at AS record_updated_at,
                       s.student_name AS student_name,
                       ass.attendance_date AS attendance_date, ass.created_at AS session_created_at,
                       cs.id AS schedule_row_id, cs.subject_id AS subject_id, cs.day_of_week AS day_of_week,
                       cs.start_time AS start_time, cs.end_time AS end_time, cs.room AS room,
                       cs.created_at AS schedule_created_at, cs.updated_at AS schedule_updated_at,
                       sub.subject_name AS subject_name, sub.subject_code AS subject_code
                FROM attendance_records ar
                JOIN attendance_sessions ass ON ar.session_id = ass.id
                JOIN class_schedules cs ON ass.schedule_id = cs.id
                JOIN subjects sub ON cs.subject_id = sub.id
                JOIN students s ON ar.student_id = s.id';
    }

    private function hydrateSessions(\PDOStatement $stmt): array
    {
        $sessions = [];
        while ($row = $stmt->fetch()) {
            $sessions[] = $this->hydrateSessionWithSchedule($row);
        }

        return $sessions;
    }

    private function hydrateSession(array $row): AttendanceSession
    {
        return new AttendanceSession(
            (int)$row['id'],
            (int)$row['schedule_id'],
            $row['attendance_date'],
            new DateTimeImmutable($row['created_at'])
        );
    }

    private function hydrateSessionWithSchedule(array $row): AttendanceSession
    {
        $session = new AttendanceSession(
            (int)$row['session_id'],
            (int)$row['schedule_id'],
            $row['attendance_date'],
            new DateTimeImmutable($row['session_created_at'])
        );

        $schedule = new ClassSchedule(
            (int)$row['schedule_row_id'],
            (int)$row['subject_id'],
            DayOfWeek::tryFrom($row['day_of_week']) ?? DayOfWeek::MONDAY,
            $row['start_time'],
            $row['end_time'],
            $row['room'] ?? null,
            new DateTimeImmutable($row['schedule_created_at']),
            new DateTimeImmutable($row['schedule_updated_at'])
        );

        $schedule->setSubject($this->hydrateSubject($row));
        $session->schedule = $schedule;

        return $session;
    }

    private function hydrateRecord(array $row): AttendanceRecord
    {
        return new AttendanceRecord(
            (int)$row['id'],
            (int)$row['session_id'],
            (int)$row['student_id'],
            AttendanceStatus::tryFrom($row['status']) ?? AttendanceStatus::PRESENT,
            $row['reason'] ?? null,
            new DateTimeImmutable($row['created_at']),
            new DateTimeImmutable($row['updated_at'])
        );
    }

    private function hydrateRecordFull(array $row): AttendanceRecord
    {
        $record = new AttendanceRecord(
            (int)$row['record_id'],
            (int)$row['session_id'],
            (int)$row['student_id'],
            AttendanceStatus::tryFrom($row['status']) ?? AttendanceStatus::PRESENT,
            $row['reason'] ?? null,
            new DateTimeImmutable($row['record_created_at']),
            new DateTimeImmutable($row['record_updated_at'])
        );

        $record->student = new Student(
            (int)$row['student_id'],
            $row['student_name'],
            new DateTimeImmutable(),
            new DateTimeImmutable()
        );

        $session = new AttendanceSession(
            (int)$row['session_id'],
            (int)$row['schedule_row_id'],
            $row['attendance_date'],
            new DateTimeImmutable($row['session_created_at'])
        );

        $schedule = new ClassSchedule(
            (int)$row['schedule_row_id'],
            (int)$row['subject_id'],
            DayOfWeek::tryFrom($row['day_of_week']) ?? DayOfWeek::MONDAY,
            $row['start_time'],
            $row['end_time'],
            $row['room'] ?? null,
            new DateTimeImmutable($row['schedule_created_at']),
            new DateTimeImmutable($row['schedule_updated_at'])
        );

        $schedule->setSubject($this->hydrateSubject($row));
        $session->schedule = $schedule;
        $record->session = $session;

        return $record;
    }

    private function hydrateSubject(array $row): Subject
    {
        return new Subject(
            (int)$row['subject_id'],
            $row['subject_name'],
            $row['subject_code'],
            new DateTimeImmutable(),
            new DateTimeImmutable()
        );
    }
}
