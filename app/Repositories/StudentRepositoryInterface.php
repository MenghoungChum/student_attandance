<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Student;

interface StudentRepositoryInterface
{
    public function findById(int $id): ?Student;
    public function findAll(int $limit = 15, int $offset = 0, string $search = ''): array;
    public function getAll(): array;
    public function count(string $search = ''): int;
    public function save(Student $student): void;
    public function delete(int $id): bool;
    public function exists(string $studentName, ?int $excludeId = null): bool;
}
