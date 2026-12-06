<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\ClassSchedule;
use App\Models\Subject;
use App\Enums\DayOfWeek;
use DateTimeImmutable;
use PDO;

class ScheduleRepository implements ScheduleRepositoryInterface
{
    public function __construct(private PDO $db)
    {
    }

    public function findById(int $id): ?ClassSchedule
    {
        $stmt = $this->db->prepare(
            'SELECT cs.*, s.subject_name, s.subject_code FROM class_schedules cs
             JOIN subjects s ON cs.subject_id = s.id
             WHERE cs.id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return $this->hydrate($row);
    }

    public function findAll(int $limit = 15, int $offset = 0, string $search = ''): array
    {
        $sql = 'SELECT cs.*, s.subject_name, s.subject_code FROM class_schedules cs
                JOIN subjects s ON cs.subject_id = s.id';
        $params = [];

        if ($search !== '') {
            $sql .= ' WHERE s.subject_name LIKE ? OR s.subject_code LIKE ? OR cs.day_of_week LIKE ? OR cs.room LIKE ?';
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $sql .= ' ORDER BY FIELD(cs.day_of_week, "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"), cs.start_time ASC LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        $schedules = [];
        while ($row = $stmt->fetch()) {
            $schedules[] = $this->hydrate($row);
        }

        return $schedules;
    }

    public function count(string $search = ''): int
    {
        $sql = 'SELECT COUNT(*) FROM class_schedules cs JOIN subjects s ON cs.subject_id = s.id';
        $params = [];

        if ($search !== '') {
            $sql .= ' WHERE s.subject_name LIKE ? OR s.subject_code LIKE ? OR cs.day_of_week LIKE ? OR cs.room LIKE ?';
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT cs.*, s.subject_name, s.subject_code FROM class_schedules cs JOIN subjects s ON cs.subject_id = s.id ORDER BY FIELD(cs.day_of_week, "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"), cs.start_time ASC');
        $schedules = [];
        while ($row = $stmt->fetch()) {
            $schedules[] = $this->hydrate($row);
        }
        return $schedules;
    }

    public function getByDay(string $dayOfWeek): array
    {
        $stmt = $this->db->prepare('SELECT cs.*, s.subject_name, s.subject_code FROM class_schedules cs JOIN subjects s ON cs.subject_id = s.id WHERE cs.day_of_week = ? ORDER BY cs.start_time ASC');
        $stmt->execute([$dayOfWeek]);

        $schedules = [];
        while ($row = $stmt->fetch()) {
            $schedules[] = $this->hydrate($row);
        }

        return $schedules;
    }

    public function getUpcoming(int $limit = 5): array
    {
        $today = DayOfWeek::today()->value;
        $now = date('H:i:s');

        $stmt = $this->db->prepare('SELECT cs.*, s.subject_name, s.subject_code FROM class_schedules cs JOIN subjects s ON cs.subject_id = s.id WHERE cs.day_of_week = ? AND cs.start_time >= ? ORDER BY cs.start_time ASC LIMIT ' . (int)$limit);
        $stmt->execute([$today, $now]);

        $schedules = [];
        while ($row = $stmt->fetch()) {
            $schedules[] = $this->hydrate($row);
        }

        return $schedules;
    }

    public function save(ClassSchedule $schedule): void
    {
        if ($schedule->id === null) {
            $stmt = $this->db->prepare(
                'INSERT INTO class_schedules (subject_id, day_of_week, start_time, end_time, room, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $schedule->subjectId,
                $schedule->dayOfWeek->value,
                $schedule->startTime,
                $schedule->endTime,
                $schedule->room,
                $schedule->createdAt->format('Y-m-d H:i:s'),
                $schedule->updatedAt->format('Y-m-d H:i:s'),
            ]);
            $schedule->id = (int)$this->db->lastInsertId();
        } else {
            $stmt = $this->db->prepare(
                'UPDATE class_schedules SET subject_id = ?, day_of_week = ?, start_time = ?, end_time = ?, room = ?, updated_at = ? WHERE id = ?'
            );
            $stmt->execute([
                $schedule->subjectId,
                $schedule->dayOfWeek->value,
                $schedule->startTime,
                $schedule->endTime,
                $schedule->room,
                (new DateTimeImmutable())->format('Y-m-d H:i:s'),
                $schedule->id,
            ]);
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM class_schedules WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    public function existsForSubjectDayTime(int $subjectId, string $dayOfWeek, string $startTime, string $endTime, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM class_schedules WHERE subject_id = ? AND day_of_week = ? AND start_time = ? AND end_time = ?';
        $params = [$subjectId, $dayOfWeek, $startTime, $endTime];

        if ($excludeId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchColumn() > 0;
    }

    public function existsOverlapping(int $subjectId, string $dayOfWeek, string $startTime, string $endTime, ?string $room, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM class_schedules WHERE day_of_week = ? AND start_time < ? AND end_time > ? AND (subject_id = ?';
        $params = [$dayOfWeek, $endTime, $startTime, $subjectId];

        if ($room !== null && $room !== '') {
            $sql .= ' OR room = ?';
            $params[] = $room;
        }

        $sql .= ')';

        if ($excludeId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchColumn() > 0;
    }

    private function hydrate(array $row): ClassSchedule
    {
        $schedule = new ClassSchedule(
            (int)$row['id'],
            (int)$row['subject_id'],
            DayOfWeek::tryFrom($row['day_of_week']) ?? DayOfWeek::MONDAY,
            $row['start_time'],
            $row['end_time'],
            $row['room'] ?? null,
            new DateTimeImmutable($row['created_at']),
            new DateTimeImmutable($row['updated_at'])
        );

        $schedule->setSubject(new Subject(
            (int)$row['subject_id'],
            $row['subject_name'],
            $row['subject_code'],
            new DateTimeImmutable(),
            new DateTimeImmutable()
        ));

        return $schedule;
    }
}
