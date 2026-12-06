<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Subject;
use App\Repositories\SubjectRepositoryInterface;

class SubjectService
{
    public function __construct(private SubjectRepositoryInterface $repository)
    {
    }

    public function findById(int $id): ?Subject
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

    public function create(array $data): Subject
    {
        $subject = Subject::create($data['subject_name'], $data['subject_code']);
        $this->repository->save($subject);
        return $subject;
    }

    public function update(int $id, array $data): Subject
    {
        $subject = $this->repository->findById($id);
        if (!$subject) {
            throw new \RuntimeException("Subject not found");
        }

        $subject->update($data['subject_name'], $data['subject_code']);
        $this->repository->save($subject);

        return $subject;
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function exists(string $subjectCode, ?int $excludeId = null): bool
    {
        return $this->repository->exists($subjectCode, $excludeId);
    }

    public function existsByName(string $subjectName, ?int $excludeId = null): bool
    {
        return $this->repository->existsByName($subjectName, $excludeId);
    }
}
