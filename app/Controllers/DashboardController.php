<?php

namespace App\Controllers;

use App\Services\AttendanceService;
use App\Services\ScheduleService;
use App\Services\StudentService;
use App\Services\SubjectService;

class DashboardController
{
    public function __construct(
        private AttendanceService $attendanceService,
        private ScheduleService $scheduleService,
        private StudentService $studentService,
        private SubjectService $subjectService
    ) {
    }

    public function index(): void
    {
        $stats = [
            'total_students' => $this->studentService->count(),
            'total_subjects' => $this->subjectService->count(),
            'total_schedules' => $this->scheduleService->count(),
            'today_sessions' => $this->attendanceService->getTodaySessionsCount(),
            'today_attendance' => $this->attendanceService->getTodayAttendanceStats(),
        ];

        $recentSessions = $this->attendanceService->getRecentSessions(5);
        $upcomingSchedules = $this->scheduleService->getUpcoming(5);

        view('pages/dashboard/index', compact('stats', 'recentSessions', 'upcomingSchedules'));
    }
}
