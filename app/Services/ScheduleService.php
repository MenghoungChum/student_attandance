<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ClassSchedule;
use App\Enums\DayOfWeek;
use App\Repositories\ScheduleRepositoryInterface;

class ScheduleService
{
    public function __construct(private ScheduleRepositoryInterface $repository)
    {
    }

    public function findById(int $id): ?ClassSchedule
    {
        return $this->repository->findById($id);
    }

    public function getAll(int $page = 1, int $perPage = 15, string $search = ''): array
    {
        $offset = ($page - 1) * $perPage;
        $data = $this->repository->findAll($perPage, $offset, $search);
        $total = $this->repository->count($search);

        return [
            'data' => $data,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'last_page' => (int)ceil($total / $perPage),
                'from' => $offset + 1,
                'to' => min($offset + $perPage, $total),
            ],
        ];
    }

    public function getAllList(): array
    {
        return $this->repository->getAll();
    }

    public function count(): int
    {
        return $this->repository->count();
    }

    public function getUpcoming(int $limit = 5): array
    {
        return $this->repository->getUpcoming($limit);
    }

    public function create(array $data): ClassSchedule
    {
        $schedule = ClassSchedule::create(
            (int)$data['subject_id'],
            DayOfWeek::fromName($data['day_of_week']) ?? DayOfWeek::MONDAY,
            $data['start_time'],
            $data['end_time'],
            $data['room'] ?? null
        );

        $this->repository->save($schedule);
        return $schedule;
    }

    public function update(int $id, array $data): ClassSchedule
    {
        $schedule = $this->repository->findById($id);
        if (!$schedule) {
            throw new \RuntimeException("Schedule not found");
        }

        $schedule->update(
            (int)$data['subject_id'],
            DayOfWeek::fromName($data['day_of_week']) ?? DayOfWeek::MONDAY,
            $data['start_time'],
            $data['end_time'],
            $data['room'] ?? null
        );

        $this->repository->save($schedule);

        return $schedule;
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function existsForSubjectDayTime(int $subjectId, string $dayOfWeek, string $startTime, string $endTime, ?int $excludeId = null): bool
    {
        return $this->repository->existsForSubjectDayTime($subjectId, $dayOfWeek, $startTime, $endTime, $excludeId);
    }

    public function hasConflict(int $subjectId, string $dayOfWeek, string $startTime, string $endTime, ?string $room, ?int $excludeId = null): bool
    {
        return $this->repository->existsOverlapping($subjectId, $dayOfWeek, $startTime, $endTime, $room, $excludeId);
    }
}
