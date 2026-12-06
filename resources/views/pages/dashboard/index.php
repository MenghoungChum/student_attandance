<?php include __DIR__ . '/../../components/alert.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Dashboard</h1>
    <div class="text-muted small">
        <i class="bi bi-calendar3 me-1"></i>
        <?= DateHelper::format(DateHelper::today(), 'l, F j, Y') ?>
    </div>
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
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= url('/attendance/track') ?>" class="btn btn-primary">
                        <i class="bi bi-check2-square me-2"></i>
                        Mark Attendance
                    </a>
                    <a href="<?= url('/students/create') ?>" class="btn btn-outline-primary">
                        <i class="bi bi-person-plus me-2"></i>
                        Add Student
                    </a>
                    <a href="<?= url('/schedules/create') ?>" class="btn btn-outline-success">
                        <i class="bi bi-calendar-plus me-2"></i>
                        Create Schedule
                    </a>
                    <a href="<?= url('/reports') ?>" class="btn btn-outline-info">
                        <i class="bi bi-graph-up me-2"></i>
                        View Reports
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Sessions</h5>
                <a href="<?= url('/attendance/history') ?>" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentSessions)): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-clock-history fs-1"></i>
                        <p class="mt-2 mb-0">No recent sessions</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Subject</th>
                                    <th>Time</th>
                                    <th>Room</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentSessions as $session): ?>
                                    <?php if ($session->schedule): ?>
                                    <tr>
                                        <td><?= DateHelper::format($session->attendanceDate) ?></td>
                                        <td><?= htmlspecialchars($session->schedule->getSubjectName() ?? '') ?></td>
                                        <td><?= DateHelper::formatTime($session->schedule->startTime) ?> - <?= DateHelper::formatTime($session->schedule->endTime) ?></td>
                                        <td><?= htmlspecialchars($session->schedule->room ?? '-') ?></td>
                                    </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Upcoming Classes</h5>
                <a href="<?= url('/schedules') ?>" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($upcomingSchedules)): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-calendar-event fs-1"></i>
                        <p class="mt-2 mb-0">No upcoming classes</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Day</th>
                                    <th>Subject</th>
                                    <th>Time</th>
                                    <th>Room</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($upcomingSchedules as $schedule): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($schedule->dayOfWeek->value) ?></td>
                                        <td><?= htmlspecialchars($schedule->getSubjectName() ?? '') ?></td>
                                        <td><?= DateHelper::formatTime($schedule->startTime) ?> - <?= DateHelper::formatTime($schedule->endTime) ?></td>
                                        <td><?= htmlspecialchars($schedule->room ?? '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>