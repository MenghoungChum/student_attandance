<?php include __DIR__ . '/../../components/alert.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Subject Attendance Report</h1>
    <a href="<?= url('/reports') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>
        Back
    </a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="<?= url('/reports/subject') ?>" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Select Subject</label>
                <select class="form-select" name="subject_id" required>
                    <option value="">Select Subject</option>
                    <?php foreach ($subjects as $subject): ?>
                        <option value="<?= (int)$subject->id ?>" <?= $selectedSubjectId === (int)$subject->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($subject->subjectCode) ?> - <?= htmlspecialchars($subject->subjectName) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-search me-2"></i>
                    Generate Report
                </button>
                <?php if ($selectedSubjectId > 0): ?>
                    <a href="<?= url('/reports/subject') ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise me-2"></i>
                        Refresh
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php if ($selectedSubjectId > 0): ?>
    <?php if ($report): ?>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">
                    Subject: <?= htmlspecialchars($report['subject']->subjectName) ?>
                    <span class="badge bg-secondary"><?= htmlspecialchars($report['subject']->subjectCode) ?></span>
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-center">
                                <div class="fw-bold fs-2 text-success"><?= $report['summary']['present'] ?></div>
                                <div class="text-muted small">Present</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-center">
                                <div class="fw-bold fs-2 text-danger"><?= $report['summary']['absent'] ?></div>
                                <div class="text-muted small">Absent</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-center">
                                <div class="fw-bold fs-2 text-warning"><?= $report['summary']['permission'] ?></div>
                                <div class="text-muted small">Permission</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-center">
                                <div class="fw-bold fs-2 text-primary"><?= $report['summary']['attendance_rate'] ?>%</div>
                                <div class="text-muted small">Present Rate<br>(Present / Total Records)</div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (empty($report['students'])): ?>
                    <div class="alert alert-info mb-0">No attendance records for this subject yet.</div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th class="text-center">Total Records</th>
                                <th class="text-center">Present</th>
                                <th class="text-center">Absent</th>
                                <th class="text-center">Permission</th>
                                <th class="text-center">Present Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($report['students'] as $student): ?>
                                <?php
                                $rate = $student['total_sessions'] > 0 ? round(($student['present_count'] / $student['total_sessions']) * 100, 2) : 0;
                                ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($student['student_name']) ?></strong></td>
                                    <td class="text-center"><?= $student['total_sessions'] ?></td>
                                    <td class="text-center text-success"><?= $student['present_count'] ?></td>
                                    <td class="text-center text-danger"><?= $student['absent_count'] ?></td>
                                    <td class="text-center text-warning"><?= $student['permission_count'] ?></td>
                                    <td class="text-center fw-bold"><?= $rate ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">Subject not found</div>
    <?php endif; ?>
<?php endif; ?>
