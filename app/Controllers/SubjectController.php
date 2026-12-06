<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\ResponseHelper;
use App\Helpers\ValidationHelper;
use App\Services\SubjectService;

class SubjectController
{
    public function __construct(private SubjectService $subjectService)
    {
    }

    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 15;
        $search = trim((string)($_GET['search'] ?? ''));

        $result = $this->subjectService->getAll($page, $perPage, $search);

        view('pages/subjects/index', [
            'subjects' => $result['data'],
            'pagination' => $result['pagination'],
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        view('pages/subjects/create');
    }

    public function store(): void
    {
        $data = $_POST;
        $errors = ValidationHelper::validateSubject($data);

        $name = trim((string)($data['subject_name'] ?? ''));
        $code = strtoupper(trim((string)($data['subject_code'] ?? '')));

        if (!isset($errors['subject_name']) && $this->subjectService->existsByName($name)) {
            $errors['subject_name'] = 'A subject with this name already exists';
        }

        if (!isset($errors['subject_code']) && $this->subjectService->exists($code)) {
            $errors['subject_code'] = 'A subject with this code already exists';
        }

        if ($errors !== []) {
            ResponseHelper::backWithErrors($errors, $data);
        }

        $this->subjectService->create([
            'subject_name' => $name,
            'subject_code' => $code,
        ]);

        ResponseHelper::redirectWithSuccess('/subjects', 'Subject created successfully');
    }

    public function edit(int $id): void
    {
        $subject = $this->subjectService->findById($id);
        if (!$subject) {
            ResponseHelper::notFound('Subject not found');
        }

        view('pages/subjects/edit', compact('subject'));
    }

    public function update(int $id): void
    {
        $subject = $this->subjectService->findById($id);
        if (!$subject) {
            ResponseHelper::notFound('Subject not found');
        }

        $data = $_POST;
        $errors = ValidationHelper::validateSubject($data, $id);

        $name = trim((string)($data['subject_name'] ?? ''));
        $code = strtoupper(trim((string)($data['subject_code'] ?? '')));

        if (!isset($errors['subject_name']) && $this->subjectService->existsByName($name, $id)) {
            $errors['subject_name'] = 'A subject with this name already exists';
        }

        if (!isset($errors['subject_code']) && $this->subjectService->exists($code, $id)) {
            $errors['subject_code'] = 'A subject with this code already exists';
        }

        if ($errors !== []) {
            ResponseHelper::backWithErrors($errors, $data);
        }

        $this->subjectService->update($id, [
            'subject_name' => $name,
            'subject_code' => $code,
        ]);

        ResponseHelper::redirectWithSuccess('/subjects', 'Subject updated successfully');
    }

    public function destroy(int $id): void
    {
        $subject = $this->subjectService->findById($id);
        if (!$subject) {
            ResponseHelper::notFound('Subject not found');
        }

        $this->subjectService->delete($id);
        ResponseHelper::redirectWithSuccess('/subjects', 'Subject deleted successfully');
    }
}
