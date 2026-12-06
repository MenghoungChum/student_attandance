<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Student;
use App\Repositories\StudentRepositoryInterface;

class StudentService
{
    public function __construct(private StudentRepositoryInterface $repository)
    {
    }

    public function findById(int $id): ?Student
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

    public function count(): int
    {
        return $this->repository->count();
    }

    public function getAllList(): array
    {
        return $this->repository->getAll();
    }

    public function create(array $data): Student
    {
        $student = Student::create($data['student_name']);
        $this->repository->save($student);
        return $student;
    }

    public function update(int $id, array $data): Student
    {
        $student = $this->repository->findById($id);
        if (!$student) {
            throw new \RuntimeException("Student not found");
        }

        $student->updateName($data['student_name']);
        $this->repository->save($student);

        return $student;
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function exists(string $studentName, ?int $excludeId = null): bool
    {
        return $this->repository->exists($studentName, $excludeId);
    }
}
