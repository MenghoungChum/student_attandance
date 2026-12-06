<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\ReportService;
use App\Services\StudentService;
use App\Services\SubjectService;

class ReportController
{
    public function __construct(
        private ReportService $reportService,
        private StudentService $studentService,
        private SubjectService $subjectService
    ) {
    }

    public function index(): void
    {
        $stats = $this->reportService->getOverallStats();
        $recent = $this->reportService->getRecentActivity(20);

        view('pages/reports/index', compact('stats', 'recent'));
    }

    public function studentReport(): void
    {
        $students = $this->studentService->getAllList();
        $selectedStudentId = !empty($_GET['student_id']) ? (int)$_GET['student_id'] : 0;
        $report = $selectedStudentId > 0 ? $this->reportService->getStudentReport($selectedStudentId) : [];

        view('pages/reports/student-report', compact('students', 'selectedStudentId', 'report'));
    }

    public function subjectReport(): void
    {
        $subjects = $this->subjectService->getAllList();
        $selectedSubjectId = !empty($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;
        $report = $selectedSubjectId > 0 ? $this->reportService->getSubjectReport($selectedSubjectId) : [];

        view('pages/reports/subject-report', compact('subjects', 'selectedSubjectId', 'report'));
    }

    public function exportCsv(): never
    {
        $records = $this->reportService->getAllRecords();

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="attendance-export-' . date('Ymd-His') . '.csv"');

        $output = fopen('php://output', 'wb');
        fputcsv($output, ['Date', 'Subject Code', 'Subject', 'Student', 'Status', 'Reason', 'Recorded At']);

        foreach ($records as $record) {
            fputcsv($output, [
                $record->session->attendanceDate ?? '',
                $record->session?->schedule?->getSubjectCode() ?? '',
                $record->session?->schedule?->getSubjectName() ?? '',
                $record->student->studentName ?? '',
                $record->status->label(),
                $record->reason ?? '',
                $record->createdAt->format('Y-m-d H:i:s'),
            ]);
        }

        fclose($output);
        exit;
    }
}
