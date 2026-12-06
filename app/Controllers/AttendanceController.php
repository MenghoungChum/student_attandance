<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Enums\AttendanceStatus;
use App\Helpers\ResponseHelper;
use App\Services\AttendanceService;
use App\Services\StudentService;
use App\Services\SubjectService;

class AttendanceController
{
    public function __construct(
        private AttendanceService $attendanceService,
        private StudentService $studentService,
        private SubjectService $subjectService
    ) {
    }

    public function index(): void
    {
        $matchingSchedules = $this->attendanceService->getMatchingSchedulesForNow();
        $activeSessions = $this->attendanceService->getActiveSessions();
        $stats = $this->attendanceService->getTodayAttendanceStats();

        view('pages/attendance/index', compact('matchingSchedules', 'activeSessions', 'stats'));
    }

    public function track(): void
    {
        $session = null;
        $sessionId = (int)($_GET['session_id'] ?? 0);
        $scheduleId = (int)($_GET['schedule_id'] ?? 0);
        $recorded = !empty($_GET['recorded']);

        if ($recorded) {
            $session = $this->attendanceService->findSessionById($sessionId);

            if ($session === null) {
                ResponseHelper::notFound('Attendance session not found');
            }

            $students = $this->attendanceService->getAllStudents();
            $recordMap = [];

            foreach ($this->attendanceService->findRecordsBySession($session->id) as $record) {
                $recordMap[$record->studentId] = $record;
            }

            view('pages/attendance/track-recorded', compact('session', 'students', 'recordMap'));

            return;
        }

        if ($sessionId > 0) {
            $session = $this->attendanceService->findSessionById($sessionId);

            if ($session === null) {
                ResponseHelper::notFound('Attendance session not found');
            }

            if ($session->schedule === null || !$this->attendanceService->isScheduleActiveNow($session->schedule)) {
                ResponseHelper::redirectWithError(
                    '/attendance',
                    'Attendance can only be recorded while the class is in session.'
                );
            }
        } elseif ($scheduleId > 0) {
            $schedule = $this->attendanceService->findScheduleById($scheduleId);

            if ($schedule === null) {
                ResponseHelper::notFound('Schedule not found');
            }

            if (!$this->attendanceService->isScheduleActiveNow($schedule)) {
                ResponseHelper::redirectWithError(
                    '/attendance',
                    'This class is not currently in session. Attendance can only be recorded during class time.'
                );
            }

            $session = $this->attendanceService->getOrCreateSessionForSchedule($scheduleId);
        } else {
            $matchingSchedules = $this->attendanceService->getMatchingSchedulesForNow();

            if (count($matchingSchedules) > 1) {
                ResponseHelper::redirectWithError(
                    '/attendance',
                    'Multiple classes are currently in session. Please select the class to track.'
                );
            }

            if (count($matchingSchedules) === 1) {
                $session = $this->attendanceService->getOrCreateSessionForSchedule($matchingSchedules[0]->id);
            } else {
                ResponseHelper::redirectWithError(
                    '/attendance',
                    'No class is currently in session. Attendance can only be recorded during class time.'
                );
            }
        }

        $students = $this->attendanceService->getAllStudents();
        $recordMap = [];

        foreach ($this->attendanceService->findRecordsBySession($session->id) as $record) {
            $recordMap[$record->studentId] = $record;
        }

        view('pages/attendance/track', compact('session', 'students', 'recordMap'));
    }

    public function store(): void
    {
        $sessionId = (int)($_POST['session_id'] ?? 0);
        $session = $this->attendanceService->findSessionById($sessionId);

        if ($session === null) {
            ResponseHelper::backWithErrors(
                ['session_id' => 'Attendance session not found'],
                $_POST
            );
        }

        if ($session->schedule === null || !$this->attendanceService->isScheduleActiveNow($session->schedule)) {
            ResponseHelper::redirectWithError(
                '/attendance',
                'Attendance can only be recorded while the class is in session.'
            );
        }

        $statuses = $_POST['status'] ?? [];
        $reasons = $_POST['reason'] ?? [];

        if (!is_array($statuses) || $statuses === []) {
            ResponseHelper::backWithErrors(
                ['attendance' => 'No attendance status was submitted'],
                $_POST
            );
        }

        if (!is_array($reasons)) {
            $reasons = [];
        }

        $errors = [];
        $validStatuses = AttendanceStatus::values();

        foreach ($statuses as $studentId => $statusValue) {
            $studentId = (int)$studentId;

            if ($studentId <= 0) {
                continue;
            }

            $statusValue = (string)$statusValue;

            if (!in_array($statusValue, $validStatuses, true)) {
                $errors['status'] = 'One or more attendance statuses are invalid';
                continue;
            }

            $reason = trim((string)($reasons[$studentId] ?? ($reasons[(string)$studentId] ?? '')));
            $status = AttendanceStatus::tryFrom($statusValue);

            if ($status !== null && $status->requiresReason() && $reason === '') {
                $errors['reason'] = 'A reason is required for permission status';
            }

            if (mb_strlen($reason) > 500) {
                $errors['reason'] = 'Reason must not exceed 500 characters';
            }
        }

        if ($errors !== []) {
            ResponseHelper::backWithErrors($errors, $_POST);
        }

        try {
            $this->attendanceService->recordAttendance($sessionId, $statuses, $reasons);
        } catch (\InvalidArgumentException $e) {
            ResponseHelper::backWithErrors(['attendance' => $e->getMessage()], $_POST);
        }

        ResponseHelper::redirectWithSuccess(
            '/attendance/track?session_id=' . $sessionId . '&recorded=1',
            'Attendance saved successfully'
        );
    }

    public function history(): void
    {
        $date = trim((string)($_GET['date'] ?? ''));
        $studentId = !empty($_GET['student_id']) ? (int)$_GET['student_id'] : null;
        $subjectId = !empty($_GET['subject_id']) ? (int)$_GET['subject_id'] : null;
        $status = trim((string)($_GET['status'] ?? ''));

        $records = $this->attendanceService->getAttendanceHistory($date, $studentId, $subjectId, $status);
        $students = $this->studentService->getAllList();
        $subjects = $this->subjectService->getAllList();

        view('pages/attendance/history', compact(
            'records',
            'students',
            'subjects',
            'date',
            'studentId',
            'subjectId',
            'status'
        ));
    }
}
