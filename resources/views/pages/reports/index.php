<?php include __DIR__ . '/../../components/alert.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Reports</h1>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small">Total Students</p>
                        <h2 class="mb-0 fw-bold"><?= $stats['total_students'] ?? 0 ?></h2>
                    </div>
                    <div class="stat-icon bg-primary-light">
                        <i class="bi bi-people-fill text-primary fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small">Total Subjects</p>
                        <h2 class="mb-0 fw-bold"><?= $stats['total_subjects'] ?? 0 ?></h2>
                    </div>
                    <div class="stat-icon bg-success-light">
                        <i class="bi bi-book-fill text-success fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small">Class Schedules</p>
                        <h2 class="mb-0 fw-bold"><?= $stats['total_schedules'] ?? 0 ?></h2>
                    </div>
                    <div class="stat-icon bg-info-light">
                        <i class="bi bi-calendar-week-fill text-info fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small">Today's Sessions</p>
                        <h2 class="mb-0 fw-bold"><?= $stats['today_sessions'] ?? 0 ?></h2>
                    </div>
                    <div class="stat-icon bg-warning-light">
                        <i class="bi bi-clock-fill text-warning fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Today's Attendance</h5>
            </div>
            <div class="card-body">
                <?php $today = $stats['today_attendance'] ?? ['present' => 0, 'absent' => 0, 'permission' => 0]; ?>
                <div class="row text-center">
                    <div class="col-4">
                        <div class="stat-mini">
                            <div class="text-success fw-bold fs-3"><?= $today['present'] ?? 0 ?></div>
                            <div class="text-muted small">Present</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-mini">
                            <div class="text-danger fw-bold fs-3"><?= $today['absent'] ?? 0 ?></div>
                            <div class="text-muted small">Absent</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-mini">
                            <div class="text-warning fw-bold fs-3"><?= $today['permission'] ?? 0 ?></div>
                            <div class="text-muted small">Permission</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Quick Report Links</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= url('/reports/student') ?>" class="btn btn-outline-primary">
                        <i class="bi bi-person-lines-fill me-2"></i>
                        Student Attendance Report
                    </a>
                    <a href="<?= url('/reports/subject') ?>" class="btn btn-outline-success">
                        <i class="bi bi-book-fill me-2"></i>
                        Subject Attendance Report
                    </a>
                    <a href="<?= url('/reports/export') ?>" class="btn btn-outline-info">
                        <i class="bi bi-download me-2"></i>
                        Export All Data (CSV)
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0">
        <h5 class="mb-0">Recent Attendance Activity</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Subject</th>
                        <th>Student</th>
                        <th class="text-center">Status</th>
                        <th>Recorded</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recent)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No recent activity</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recent as $record): ?>
                            <tr>
                                <td><?= DateHelper::format($record->session->attendanceDate ?? '') ?></td>
                                <td><?= htmlspecialchars($record->session?->schedule?->getSubjectName() ?? '-') ?></td>
                                <td><?= htmlspecialchars($record->student->studentName ?? '') ?></td>
                                <td class="text-center">
                                    <?php $status = $record->status->value; ?>
                                    <?php include __DIR__ . '/../../components/status-badge.php'; ?>
                                </td>
                                <td><?= DateHelper::formatDateTime($record->createdAt->format('Y-m-d H:i:s')) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
