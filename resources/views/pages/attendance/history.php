<?php include __DIR__ . '/../../components/alert.php'; ?>

<div class="history-page">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Attendance History</h1>
        <a href="<?= url('/attendance') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            Back
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="<?= url('/attendance/history') ?>" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Date</label>
                    <input type="date" class="form-control" name="date" value="<?= htmlspecialchars($date) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Student</label>
                    <select class="form-select" name="student_id">
                        <option value="">All Students</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?= (int)$student->id ?>" <?= $studentId === (int)$student->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($student->studentName) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Subject</label>
                    <select class="form-select" name="subject_id">
                        <option value="">All Subjects</option>
                        <?php foreach ($subjects as $subject): ?>
                            <option value="<?= (int)$subject->id ?>" <?= $subjectId === (int)$subject->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($subject->subjectName) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="">All Status</option>
                        <option value="present" <?= $status === 'present' ? 'selected' : '' ?>>Present</option>
                        <option value="absent" <?= $status === 'absent' ? 'selected' : '' ?>>Absent</option>
                        <option value="permission" <?= $status === 'permission' ? 'selected' : '' ?>>Permission</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-2"></i>
                        Filter
                    </button>
                    <a href="<?= url('/attendance/history') ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-2"></i>
                        Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm history-list-card">
        <div class="card-body p-0 history-list-body">
            <?php if (empty($records)): ?>
                <div class="text-center py-5 history-empty">
                    <i class="bi bi-clock-history fs-1 text-muted"></i>
                    <h5 class="mt-3 text-muted">No attendance records found</h5>
                    <p class="text-muted">Try adjusting your filters</p>
                </div>
            <?php else: ?>
                <div class="table-responsive history-table-scroll">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Subject</th>
                                <th>Student</th>
                                <th class="text-center">Status</th>
                                <th>Reason</th>
                                <th>Recorded</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($records as $record): ?>
                                <tr>
                                    <td><?= DateHelper::format($record->session->attendanceDate ?? '') ?></td>
                                    <td>
                                        <?php if ($record->session && $record->session->schedule): ?>
                                            <strong><?= htmlspecialchars($record->session->schedule->getSubjectName() ?? '') ?></strong>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($record->student->studentName ?? '') ?></td>
                                    <td class="text-center">
                                        <?php $status = $record->status->value; ?>
                                        <?php include __DIR__ . '/../../components/status-badge.php'; ?>
                                    </td>
                                    <td>
                                        <?php if ($record->reason): ?>
                                            <span class="text-muted small"><?= htmlspecialchars($record->reason) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-muted small">
                                        <?= DateHelper::formatDateTime($record->createdAt->format('Y-m-d H:i:s')) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
