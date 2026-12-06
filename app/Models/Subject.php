<?php

declare(strict_types=1);

namespace App\Models;

use DateTimeImmutable;

class Subject
{
    public function __construct(
        public ?int $id,
        public string $subjectName,
        public string $subjectCode,
        public readonly DateTimeImmutable $createdAt,
        public readonly DateTimeImmutable $updatedAt
    ) {
    }

    public static function create(string $subjectName, string $subjectCode): self
    {
        $now = new DateTimeImmutable();
        return new self(null, $subjectName, $subjectCode, $now, $now);
    }

    public function update(string $subjectName, string $subjectCode): void
    {
        $this->subjectName = $subjectName;
        $this->subjectCode = $subjectCode;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'subject_name' => $this->subjectName,
            'subject_code' => $this->subjectCode,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt->format('Y-m-d H:i:s'),
        ];
    }
}
