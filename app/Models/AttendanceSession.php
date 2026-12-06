<?php

declare(strict_types=1);

namespace App\Models;

use DateTimeImmutable;

class AttendanceSession
{
    public function __construct(
        public readonly ?int $id,
        public int $scheduleId,
        public string $attendanceDate,
        public readonly DateTimeImmutable $createdAt,
        public ClassSchedule|null $schedule = null
    ) {
    }

    public static function create(int $scheduleId, string $attendanceDate): self
    {
        $now = new DateTimeImmutable();
        return new self(null, $scheduleId, $attendanceDate, $now);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'schedule_id' => $this->scheduleId,
            'attendance_date' => $this->attendanceDate,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
        ];
    }
}
