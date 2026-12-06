<?php if (!$session || !$session->schedule): ?>
    <?php include __DIR__ . '/../../components/alert.php'; ?>

    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle me-2"></i>
        No active session found. Please check the schedule or select a class from the attendance page.
    </div>
    <a href="<?= url('/attendance') ?>" class="btn btn-primary">
        <i class="bi bi-arrow-left me-2"></i>
        Back to Attendance
    </a>
<?php else: ?>
    <div class="track-page">
        <?php include __DIR__ . '/../../components/alert.php'; ?>

        <div class="d-flex justify-content-between align-items-center mb-4 track-toolbar">
            <div>
                <h1 class="h3 mb-1">Attendance Recorded</h1>
                <p class="text-muted mb-0">
                    <?= htmlspecialchars($session->schedule->getSubjectName() ?? '') ?>
                    | <?= DateHelper::format($session->attendanceDate) ?>
                    | <?= DateHelper::formatTime($session->schedule->startTime) ?> - <?= DateHelper::formatTime($session->schedule->endTime) ?>
                    <?= $session->schedule->room ? ' | ' . htmlspecialchars($session->schedule->room) : '' ?>
                </p>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="<?= url('/attendance') ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>
                    Back
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Attendance Summary</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-borderless mb-0">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Student</th>
                                <th class="text-center" style="width: 140px;">Status</th>
                                <th style="width: 300px;">Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $statusCounts = ['present' => 0, 'absent' => 0, 'permission' => 0];
                            foreach ($students as $index => $student): ?>
                                <?php
                                $record = $recordMap[$student->id] ?? null;
                                $status = $record !== null ? $record->status->value : 'absent';
                                $reason = $record !== null ? $record->reason : '';
                                $statusCounts[$status]++;
                                ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($student->studentName) ?></td>
                                    <td class="text-center">
                                        <span class="badge badge-<?= match ($status) {
                                            'present' => 'success',
                                            'absent' => 'danger',
                                            'permission' => 'warning',
                                            default => 'secondary',
                                        } ?> small">
                                            <?= match ($status) {
                                                'present' => 'Present',
                                                'absent' => 'Absent',
                                                'permission' => 'Permission',
                                                default => $status,
                                            } ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= $status === 'permission' && $reason ? htmlspecialchars($reason) : ($status === 'permission' ? '—' : '-') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <div class="d-flex justify-content-between small text-muted">
                        <span>Present: <?= $statusCounts['present'] ?></span>
                        <span>Absent: <?= $statusCounts['absent'] ?></span>
                        <span>Permission: <?= $statusCounts['permission'] ?></span>
                    </div>
                    <p class="mt-2">
                        <small>All attendance has been recorded for this session.</small>
                    </p>
                    <p class="mt-2">
                        <small>Track again when the next session starts.</small>
                    </p>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>