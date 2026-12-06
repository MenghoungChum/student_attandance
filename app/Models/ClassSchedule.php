<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DayOfWeek;
use DateTimeImmutable;

class ClassSchedule
{
    public function __construct(
        public ?int $id,
        public int $subjectId,
        public DayOfWeek $dayOfWeek,
        public string $startTime,
        public string $endTime,
        public ?string $room,
        public readonly DateTimeImmutable $createdAt,
        public readonly DateTimeImmutable $updatedAt
    ) {
    }

    public static function create(int $subjectId, DayOfWeek $dayOfWeek, string $startTime, string $endTime, ?string $room = null): self
    {
        $now = new DateTimeImmutable();
        return new self(null, $subjectId, $dayOfWeek, $startTime, $endTime, $room, $now, $now);
    }

    public function update(int $subjectId, DayOfWeek $dayOfWeek, string $startTime, string $endTime, ?string $room = null): void
    {
        $this->subjectId = $subjectId;
        $this->dayOfWeek = $dayOfWeek;
        $this->startTime = $startTime;
        $this->endTime = $endTime;
        $this->room = $room;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'subject_id' => $this->subjectId,
            'day_of_week' => $this->dayOfWeek->value,
            'start_time' => $this->startTime,
            'end_time' => $this->endTime,
            'room' => $this->room,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt->format('Y-m-d H:i:s'),
        ];
    }

    public function getSubjectName(): ?string
    {
        return $this->subject?->subjectName ?? null;
    }

    public function getSubjectCode(): ?string
    {
        return $this->subject?->subjectCode ?? null;
    }

    public function getSubject(): ?Subject
    {
        return $this->subject;
    }

    public function setSubject(?Subject $subject): void
    {
        $this->subject = $subject;
    }

    private ?Subject $subject = null;
}
