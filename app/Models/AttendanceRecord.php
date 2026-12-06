<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AttendanceStatus;
use DateTimeImmutable;

class AttendanceRecord
{
    public function __construct(
        public ?int $id,
        public int $sessionId,
        public int $studentId,
        public AttendanceStatus $status,
        public ?string $reason,
        public readonly DateTimeImmutable $createdAt,
        public readonly DateTimeImmutable $updatedAt,
        public Student|null $student = null,
        public AttendanceSession|null $session = null
    ) {
    }

    public static function create(int $sessionId, int $studentId, AttendanceStatus $status, ?string $reason = null): self
    {
        $now = new DateTimeImmutable();
        return new self(null, $sessionId, $studentId, $status, $reason, $now, $now);
    }

    public function update(AttendanceStatus $status, ?string $reason = null): void
    {
        $this->status = $status;
        $this->reason = $reason;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'session_id' => $this->sessionId,
            'student_id' => $this->studentId,
            'status' => $this->status->value,
            'reason' => $this->reason,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt->format('Y-m-d H:i:s'),
        ];
    }
}
