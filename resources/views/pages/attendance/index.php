<?php include __DIR__ . '/../../components/alert.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Attendance</h1>
    <div class="btn-group">
        <a href="<?= url('/attendance/track') ?>" class="btn btn-primary">
            <i class="bi bi-check2-square me-2"></i>
            Mark Attendance
        </a>
        <a href="<?= url('/attendance/history') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-clock-history me-2"></i>
            History
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Current Session</h5>
                <?php if (count($matchingSchedules) > 1): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Multiple classes are currently in session. Please select one to mark attendance.
                    </div>
                    <div class="list-group">
                        <?php foreach ($matchingSchedules as $schedule): ?>
                            <a href="<?= url('/attendance/track?schedule_id=' . $schedule->id) ?>" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= htmlspecialchars($schedule->getSubjectName() ?? '') ?></strong>
                                        <br>
                                        <small class="text-muted">
                                            <?= DateHelper::formatTime($schedule->startTime) ?> - <?= DateHelper::formatTime($schedule->endTime) ?>
                                            <?= $schedule->room ? ' | ' . htmlspecialchars($schedule->room) : '' ?>
                                        </small>
                                    </div>
                                    <i class="bi bi-chevron-right text-muted"></i>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php elseif (count($matchingSchedules) === 1): ?>
                    <?php $schedule = $matchingSchedules[0]; ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-2"></i>
                        Active session found
                    </div>
                    <div class="mb-3">
                        <strong><?= htmlspecialchars($schedule->getSubjectName() ?? '') ?></strong>
                        <br>
                        <small class="text-muted">
                            <?= DateHelper::formatTime($schedule->startTime) ?> - <?= DateHelper::formatTime($schedule->endTime) ?>
                            <?= $schedule->room ? ' | ' . htmlspecialchars($schedule->room) : '' ?>
                        </small>
                    </div>
                    <a href="<?= url('/attendance/track?schedule_id=' . $schedule->id) ?>" class="btn btn-primary w-100">
                        <i class="bi bi-check2-square me-2"></i>
                        Mark Attendance
                    </a>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        No classes currently in session
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Classes In Session</h5>
                <?php if (empty($activeSessions)): ?>
                    <p class="text-muted mb-0">No classes are currently in session</p>
                <?php else: ?>
                    <div class="list-group">
                        <?php foreach ($activeSessions as $session): ?>
                            <?php if ($session->schedule): ?>
                            <a href="<?= url('/attendance/track?session_id=' . $session->id) ?>" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= htmlspecialchars($session->schedule->getSubjectName() ?? '') ?></strong>
                                        <br>
                                        <small class="text-muted">
                                            <?= DateHelper::formatTime($session->schedule->startTime) ?> - <?= DateHelper::formatTime($session->schedule->endTime) ?>
                                            <?= $session->schedule->room ? ' | ' . htmlspecialchars($session->schedule->room) : '' ?>
                                        </small>
                                    </div>
                                    <i class="bi bi-chevron-right text-muted"></i>
                                </div>
                            </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <p class="text-muted small mb-0 mt-3">
                    Attendance can only be marked during the scheduled class time.
                </p>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0">
        <h5 class="mb-0">Today's Attendance Summary</h5>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-4">
                <div class="stat-mini">
                    <div class="text-success fw-bold fs-2"><?= $stats['present'] ?? 0 ?></div>
                    <div class="text-muted small">Present</div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-mini">
                    <div class="text-danger fw-bold fs-2"><?= $stats['absent'] ?? 0 ?></div>
                    <div class="text-muted small">Absent</div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-mini">
                    <div class="text-warning fw-bold fs-2"><?= $stats['permission'] ?? 0 ?></div>
                    <div class="text-muted small">Permission</div>
                </div>
            </div>
        </div>
    </div>
</div>
