<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\ResponseHelper;
use App\Helpers\ValidationHelper;
use App\Services\StudentService;

class StudentController
{
    public function __construct(private StudentService $studentService)
    {
    }

    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 15;
        $search = trim((string)($_GET['search'] ?? ''));

        $result = $this->studentService->getAll($page, $perPage, $search);

        view('pages/students/index', [
            'students' => $result['data'],
            'pagination' => $result['pagination'],
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        view('pages/students/create');
    }

    public function store(): void
    {
        $data = $_POST;
        $errors = ValidationHelper::validateStudent($data);

        $name = trim((string)($data['student_name'] ?? ''));
        if (!isset($errors['student_name']) && $this->studentService->exists($name)) {
            $errors['student_name'] = 'A student with this name already exists';
        }

        if ($errors !== []) {
            ResponseHelper::backWithErrors($errors, $data);
        }

        $this->studentService->create(['student_name' => $name]);
        ResponseHelper::redirectWithSuccess('/students', 'Student created successfully');
    }

    public function edit(int $id): void
    {
        $student = $this->studentService->findById($id);
        if (!$student) {
            ResponseHelper::notFound('Student not found');
        }

        view('pages/students/edit', compact('student'));
    }

    public function update(int $id): void
    {
        $student = $this->studentService->findById($id);
        if (!$student) {
            ResponseHelper::notFound('Student not found');
        }

        $data = $_POST;
        $errors = ValidationHelper::validateStudent($data, $id);

        $name = trim((string)($data['student_name'] ?? ''));
        if (!isset($errors['student_name']) && $this->studentService->exists($name, $id)) {
            $errors['student_name'] = 'A student with this name already exists';
        }

        if ($errors !== []) {
            ResponseHelper::backWithErrors($errors, $data);
        }

        $this->studentService->update($id, ['student_name' => $name]);
        ResponseHelper::redirectWithSuccess('/students', 'Student updated successfully');
    }

    public function destroy(int $id): void
    {
        $student = $this->studentService->findById($id);
        if (!$student) {
            ResponseHelper::notFound('Student not found');
        }

        $this->studentService->delete($id);
        ResponseHelper::redirectWithSuccess('/students', 'Student deleted successfully');
    }
}
