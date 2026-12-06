<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\ClassSchedule;

interface ScheduleRepositoryInterface
{
    public function findById(int $id): ?ClassSchedule;
    public function findAll(int $limit = 15, int $offset = 0, string $search = ''): array;
    public function count(string $search = ''): int;
    public function getAll(): array;
    public function getByDay(string $dayOfWeek): array;
    public function getUpcoming(int $limit = 5): array;
    public function save(ClassSchedule $schedule): void;
    public function delete(int $id): bool;
    public function existsForSubjectDayTime(int $subjectId, string $dayOfWeek, string $startTime, string $endTime, ?int $excludeId = null): bool;
    public function existsOverlapping(int $subjectId, string $dayOfWeek, string $startTime, string $endTime, ?string $room, ?int $excludeId = null): bool;
}
