<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\ResponseHelper;
use App\Helpers\ValidationHelper;
use App\Services\ScheduleService;
use App\Services\SubjectService;

class ScheduleController
{
    public function __construct(
        private ScheduleService $scheduleService,
        private SubjectService $subjectService
    ) {
    }

    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 15;
        $search = trim((string)($_GET['search'] ?? ''));

        $result = $this->scheduleService->getAll($page, $perPage, $search);

        view('pages/schedules/index', [
            'schedules' => $result['data'],
            'pagination' => $result['pagination'],
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        $subjects = $this->subjectService->getAllList();
        view('pages/schedules/create', compact('subjects'));
    }

    public function store(): void
    {
        $data = $_POST;
        $errors = $this->validate($data);

        if ($errors !== []) {
            ResponseHelper::backWithErrors($errors, $data);
        }

        $this->scheduleService->create($data);
        ResponseHelper::redirectWithSuccess('/schedules', 'Schedule created successfully');
    }

    public function edit(int $id): void
    {
        $schedule = $this->scheduleService->findById($id);
        if (!$schedule) {
            ResponseHelper::notFound('Schedule not found');
        }

        $subjects = $this->subjectService->getAllList();
        view('pages/schedules/edit', compact('schedule', 'subjects'));
    }

    public function update(int $id): void
    {
        $schedule = $this->scheduleService->findById($id);
        if (!$schedule) {
            ResponseHelper::notFound('Schedule not found');
        }

        $data = $_POST;
        $errors = $this->validate($data, $id);

        if ($errors !== []) {
            ResponseHelper::backWithErrors($errors, $data);
        }

        $this->scheduleService->update($id, $data);
        ResponseHelper::redirectWithSuccess('/schedules', 'Schedule updated successfully');
    }

    public function destroy(int $id): void
    {
        $schedule = $this->scheduleService->findById($id);
        if (!$schedule) {
            ResponseHelper::notFound('Schedule not found');
        }

        $this->scheduleService->delete($id);
        ResponseHelper::redirectWithSuccess('/schedules', 'Schedule deleted successfully');
    }

    private function validate(array $data, ?int $excludeId = null): array
    {
        $errors = ValidationHelper::validateSchedule($data, $excludeId);

        $subjectId = (int)($data['subject_id'] ?? 0);
        if ($subjectId > 0 && $this->subjectService->findById($subjectId) === null) {
            $errors['subject_id'] = 'Selected subject does not exist';
        }

        if (
            $errors === [] && $this->scheduleService->hasConflict(
                $subjectId,
                (string)($data['day_of_week'] ?? ''),
                (string)($data['start_time'] ?? ''),
                (string)($data['end_time'] ?? ''),
                trim((string)($data['room'] ?? '')) ?: null,
                $excludeId
            )
        ) {
            $errors['start_time'] = 'This schedule conflicts with an existing class (same subject or room).';
        }

        return $errors;
    }
}
