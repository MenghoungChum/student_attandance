<?php include __DIR__ . '/../../components/alert.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Student Attendance Report</h1>
    <a href="<?= url('/reports') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>
        Back
    </a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="<?= url('/reports/student') ?>" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Select Student</label>
                <select class="form-select" name="student_id" required>
                    <option value="">Select Student</option>
                    <?php foreach ($students as $student): ?>
                        <option value="<?= (int)$student->id ?>" <?= $selectedStudentId === (int)$student->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($student->studentName) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-search me-2"></i>
                    Generate Report
                </button>
                <?php if ($selectedStudentId > 0): ?>
                    <a href="<?= url('/reports/student') ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise me-2"></i>
                        Refresh
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php if ($selectedStudentId > 0): ?>
    <?php if ($report): ?>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Student: <?= htmlspecialchars($report['student']->studentName) ?></h5>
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

                <?php if (empty($report['subjects'])): ?>
                    <div class="alert alert-info mb-0">No attendance records for this student yet.</div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Subject</th>
                                <th class="text-center">Total Sessions</th>
                                <th class="text-center">Present</th>
                                <th class="text-center">Absent</th>
                                <th class="text-center">Permission</th>
                                <th class="text-center">Present Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($report['subjects'] as $subject): ?>
                                <?php
                                $rate = $subject['total_sessions'] > 0 ? round(($subject['present_count'] / $subject['total_sessions']) * 100, 2) : 0;
                                ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($subject['subject_name']) ?></strong> <span class="badge bg-secondary"><?= htmlspecialchars($subject['subject_code']) ?></span></td>
                                    <td class="text-center"><?= $subject['total_sessions'] ?></td>
                                    <td class="text-center text-success"><?= $subject['present_count'] ?></td>
                                    <td class="text-center text-danger"><?= $subject['absent_count'] ?></td>
                                    <td class="text-center text-warning"><?= $subject['permission_count'] ?></td>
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
        <div class="alert alert-warning">Student not found</div>
    <?php endif; ?>
<?php endif; ?>
