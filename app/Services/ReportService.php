<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\AttendanceRepositoryInterface;
use App\Repositories\StudentRepositoryInterface;
use App\Repositories\SubjectRepositoryInterface;
use PDO;

class ReportService
{
    public function __construct(
        private AttendanceRepositoryInterface $attendanceRepository,
        private StudentRepositoryInterface $studentRepository,
        private SubjectRepositoryInterface $subjectRepository,
        private PDO $db
    ) {
    }

    public function getStudentReport(int $studentId): array
    {
        $student = $this->studentRepository->findById($studentId);
        if (!$student) {
            return [];
        }

        $stats = $this->attendanceRepository->getAttendanceStatsByStudent($studentId);

        $totalPresent = 0;
        $totalAbsent = 0;
        $totalPermission = 0;
        $totalSessions = 0;

        foreach ($stats as $stat) {
            $totalPresent += $stat['present_count'];
            $totalAbsent += $stat['absent_count'];
            $totalPermission += $stat['permission_count'];
            $totalSessions += $stat['total_sessions'];
        }

        $attendanceRate = $totalSessions > 0 ? round(($totalPresent / $totalSessions) * 100, 2) : 0;

        return [
            'student' => $student,
            'subjects' => $stats,
            'summary' => [
                'total_sessions' => $totalSessions,
                'present' => $totalPresent,
                'absent' => $totalAbsent,
                'permission' => $totalPermission,
                'attendance_rate' => $attendanceRate,
            ],
        ];
    }

    public function getSubjectReport(int $subjectId): array
    {
        $subject = $this->subjectRepository->findById($subjectId);
        if (!$subject) {
            return [];
        }

        $stats = $this->attendanceRepository->getAttendanceStatsBySubject($subjectId);

        $totalPresent = 0;
        $totalAbsent = 0;
        $totalPermission = 0;
        $totalSessions = 0;

        foreach ($stats as $stat) {
            $totalPresent += $stat['present_count'];
            $totalAbsent += $stat['absent_count'];
            $totalPermission += $stat['permission_count'];
            $totalSessions += $stat['total_sessions'];
        }

        $attendanceRate = $totalSessions > 0 ? round(($totalPresent / $totalSessions) * 100, 2) : 0;

        return [
            'subject' => $subject,
            'students' => $stats,
            'summary' => [
                'total_sessions' => $totalSessions,
                'present' => $totalPresent,
                'absent' => $totalAbsent,
                'permission' => $totalPermission,
                'attendance_rate' => $attendanceRate,
            ],
        ];
    }

    public function getRecentActivity(int $limit = 20): array
    {
        return $this->attendanceRepository->findRecentRecords($limit);
    }

    public function getAllRecords(): array
    {
        return $this->attendanceRepository->findRecords();
    }

    public function getOverallStats(): array
    {
        $stmt = $this->db->query('SELECT COUNT(*) as total FROM students');
        $totalStudents = (int)$stmt->fetchColumn();

        $stmt = $this->db->query('SELECT COUNT(*) as total FROM subjects');
        $totalSubjects = (int)$stmt->fetchColumn();

        $stmt = $this->db->query('SELECT COUNT(*) as total FROM class_schedules');
        $totalSchedules = (int)$stmt->fetchColumn();

        $stmt = $this->db->query('SELECT COUNT(*) as total FROM attendance_sessions WHERE attendance_date = CURDATE()');
        $todaySessions = (int)$stmt->fetchColumn();

        $stmt = $this->db->query('SELECT ar.status, COUNT(*) as count FROM attendance_records ar JOIN attendance_sessions ass ON ar.session_id = ass.id WHERE ass.attendance_date = CURDATE() GROUP BY ar.status');
        $todayStats = ['present' => 0, 'absent' => 0, 'permission' => 0];
        while ($row = $stmt->fetch()) {
            $todayStats[$row['status']] = (int)$row['count'];
        }

        return [
            'total_students' => $totalStudents,
            'total_subjects' => $totalSubjects,
            'total_schedules' => $totalSchedules,
            'today_sessions' => $todaySessions,
            'today_attendance' => $todayStats,
        ];
    }
}
