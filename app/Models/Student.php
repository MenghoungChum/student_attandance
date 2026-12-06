<?php

declare(strict_types=1);

namespace App\Models;

use DateTimeImmutable;

class Student
{
    public function __construct(
        public ?int $id,
        public string $studentName,
        public readonly DateTimeImmutable $createdAt,
        public readonly DateTimeImmutable $updatedAt
    ) {
    }

    public static function create(string $studentName): self
    {
        $now = new DateTimeImmutable();
        return new self(null, $studentName, $now, $now);
    }

    public function updateName(string $studentName): void
    {
        $this->studentName = $studentName;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'student_name' => $this->studentName,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt->format('Y-m-d H:i:s'),
        ];
    }
}
