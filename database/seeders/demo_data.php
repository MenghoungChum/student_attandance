<?php

declare(strict_types=1);

require dirname(__DIR__, 2) . '/bootstrap/app.php';

$db = app('db');
$now = date('Y-m-d H:i:s');

$students = [
    'John Smith',
    'Jane Doe',
    'Michael Johnson',
    'Emily Williams',
    'David Brown',
    'Sarah Davis',
    'Christopher Miller',
    'Jessica Wilson',
    'Matthew Taylor',
    'Amanda Anderson',
];

$subjects = [
    ['Mathematics', 'MATH101'],
    ['Physics', 'PHYS101'],
    ['Chemistry', 'CHEM101'],
    ['Biology', 'BIOL101'],
    ['English Literature', 'ENG101'],
    ['Computer Science', 'CS101'],
    ['Attendance Test', 'TEST101'],
];

$schedules = [
    ['MATH101', 'Monday', '08:00:00', '09:30:00', 'Room A101'],
    ['PHYS101', 'Monday', '10:00:00', '11:30:00', 'Lab B201'],
    ['CHEM101', 'Tuesday', '09:00:00', '10:30:00', 'Lab C301'],
    ['ENG101', 'Tuesday', '13:00:00', '14:30:00', 'Room A102'],
    ['BIOL101', 'Wednesday', '08:00:00', '09:30:00', 'Room D401'],
    ['CS101', 'Wednesday', '15:00:00', '16:30:00', 'Lab E501'],
    ['MATH101', 'Thursday', '10:00:00', '11:30:00', 'Room A101'],
    ['ENG101', 'Thursday', '08:00:00', '09:30:00', 'Room A102'],
    ['CS101', 'Friday', '09:00:00', '10:30:00', 'Lab E501'],
    ['MATH101', 'Friday', '13:00:00', '14:30:00', 'Room A101'],
    ['PHYS101', 'Friday', '22:00:00', '23:59:00', 'Lab B202'],
    ['CHEM101', 'Saturday', '10:00:00', '11:30:00', 'Lab C301'],
    ['BIOL101', 'Sunday', '16:00:00', '17:30:00', 'Room D402'],
];

$schedules[] = ['TEST101', date('l'), '00:00:00', '23:59:00', 'Test Room'];

$variants = [
    ['present', null],
    ['present', null],
    ['absent', 'Sick leave'],
    ['present', null],
    ['permission', 'Family event'],
    ['present', null],
    ['present', null],
    ['absent', 'Transportation issue'],
    ['permission', 'School competition'],
    ['present', null],
];

$isoDays = [
    'Monday' => 1,
    'Tuesday' => 2,
    'Wednesday' => 3,
    'Thursday' => 4,
    'Friday' => 5,
    'Saturday' => 6,
    'Sunday' => 7,
];

$db->beginTransaction();

try {
    $studentIds = [];

    foreach ($students as $studentName) {
        $stmt = $db->prepare('SELECT id FROM students WHERE student_name = ? LIMIT 1');
        $stmt->execute([$studentName]);
        $studentId = $stmt->fetchColumn();

        if ($studentId === false) {
            $stmt = $db->prepare('INSERT INTO students (student_name, created_at, updated_at) VALUES (?, ?, ?)');
            $stmt->execute([$studentName, $now, $now]);
            $studentId = (int)$db->lastInsertId();
        }

        $studentIds[] = (int)$studentId;
    }

    $subjectIds = [];

    foreach ($subjects as [$subjectName, $subjectCode]) {
        $stmt = $db->prepare(
            'INSERT INTO subjects (subject_name, subject_code, created_at, updated_at)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id), subject_name = VALUES(subject_name)'
        );
        $stmt->execute([$subjectName, $subjectCode, $now, $now]);
        $subjectIds[$subjectCode] = (int)$db->lastInsertId();
    }

    $savedSchedules = [];

    foreach ($schedules as [$subjectCode, $day, $startTime, $endTime, $room]) {
        $subjectId = $subjectIds[$subjectCode];

        $stmt = $db->prepare(
            'SELECT id FROM class_schedules
             WHERE subject_id = ? AND day_of_week = ? AND start_time = ? AND end_time = ?
             LIMIT 1'
        );
        $stmt->execute([$subjectId, $day, $startTime, $endTime]);
        $scheduleId = $stmt->fetchColumn();

        if ($scheduleId === false) {
            $stmt = $db->prepare(
                'INSERT INTO class_schedules (subject_id, day_of_week, start_time, end_time, room, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$subjectId, $day, $startTime, $endTime, $room, $now, $now]);
            $scheduleId = (int)$db->lastInsertId();
        }

        $savedSchedules[] = [
            'id' => (int)$scheduleId,
            'subject_code' => $subjectCode,
            'day' => $day,
            'start_time' => $startTime,
            'room' => $room,
        ];
    }

    $today = new DateTimeImmutable('today');
    $todayDate = $today->format('Y-m-d');
    $todayIso = (int)$today->format('N');
    $sessionCount = 0;
    $recordCount = 0;
    $blankSessionId = null;

    foreach ($savedSchedules as $schedule) {
        $targetIso = $isoDays[$schedule['day']];
        $offset = ($todayIso - $targetIso + 7) % 7;
        $mostRecent = $today->modify(sprintf('-%d days', $offset));

        for ($week = 0; $week < 4; $week++) {
            $sessionDate = $mostRecent->modify(sprintf('-%d weeks', $week))->format('Y-m-d');
            $createdAt = $sessionDate . ' ' . $schedule['start_time'];

            $stmt = $db->prepare(
                'INSERT INTO attendance_sessions (schedule_id, attendance_date, created_at)
                 VALUES (?, ?, ?)
                 ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)'
            );
            $stmt->execute([$schedule['id'], $sessionDate, $createdAt]);
            $sessionId = (int)$db->lastInsertId();
            $sessionCount++;

            $leaveBlank = $sessionDate === $todayDate
                && ($schedule['start_time'] >= '22:00:00' || $schedule['subject_code'] === 'TEST101');

            if ($leaveBlank) {
                $stmt = $db->prepare('DELETE FROM attendance_records WHERE session_id = ?');
                $stmt->execute([$sessionId]);
                $blankSessionId = $sessionId;
                continue;
            }

            foreach ($studentIds as $index => $studentId) {
                [$status, $reason] = $variants[($index + $sessionCount) % count($variants)];

                $stmt = $db->prepare(
                    'INSERT INTO attendance_records (session_id, student_id, status, reason, created_at, updated_at)
                     VALUES (?, ?, ?, ?, ?, ?)
                     ON DUPLICATE KEY UPDATE status = VALUES(status), reason = VALUES(reason), updated_at = VALUES(updated_at)'
                );
                $stmt->execute([$sessionId, $studentId, $status, $reason, $createdAt, $createdAt]);
                $recordCount++;
            }
        }
    }

    $db->commit();

    echo "Demo data ready\n";
    echo "Students: " . count($studentIds) . "\n";
    echo "Subjects: " . count($subjectIds) . "\n";
    echo "Schedules: " . count($savedSchedules) . "\n";
    echo "Attendance sessions processed: {$sessionCount}\n";
    echo "Attendance records processed: {$recordCount}\n";
    echo "Live test class ready: Attendance Test (" . date('l') . " 00:00-23:59, Test Room)\n";

    if ($blankSessionId !== null) {
        echo "Blank session for testing: /attendance/track?session_id={$blankSessionId}\n";
    }
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Seeding failed: ' . $e->getMessage() . "\n");
    exit(1);
}
