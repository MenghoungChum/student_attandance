<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Subject;

interface SubjectRepositoryInterface
{
    public function findById(int $id): ?Subject;
    public function findAll(int $limit = 15, int $offset = 0, string $search = ''): array;
    public function count(string $search = ''): int;
    public function getAll(): array;
    public function save(Subject $subject): void;
    public function delete(int $id): bool;
    public function exists(string $subjectCode, ?int $excludeId = null): bool;
    public function existsByName(string $subjectName, ?int $excludeId = null): bool;
}
