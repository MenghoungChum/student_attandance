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
                <h1 class="h3 mb-1">Mark Attendance</h1>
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
                <?php if (!empty($students)): ?>
                    <button type="submit" form="attendance-form" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>
                        Save Attendance
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <div class="card border-0 shadow-sm track-list-card">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">Students</h5>
            </div>
            <div class="card-body p-0 track-list-body">
                <?php if (empty($students)): ?>
                    <div class="alert alert-info m-3 mb-3">
                        <i class="bi bi-info-circle me-2"></i>
                        No students found. Please add students first.
                    </div>
                <?php else: ?>
                    <form id="attendance-form" method="POST" action="<?= url('/attendance/track') ?>" class="track-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="session_id" value="<?= (int)$session->id ?>">

                        <div class="table-responsive track-table-scroll">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px;">#</th>
                                        <th>Student Name</th>
                                        <th class="text-center" style="width: 220px;">Status</th>
                                        <th style="width: 300px;">Reason (if absent/permission)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($students as $index => $student): ?>
                                        <?php
                                        $record = $recordMap[$student->id] ?? null;
                                        $isPresent = $record !== null && $record->status->value === 'present';
                                        $isPermission = $record !== null && $record->status->value === 'permission';
                                        $isAbsent = $record === null || $record->status->value === 'absent';
                                        ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= htmlspecialchars($student->studentName) ?></td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <input type="radio" class="btn-check" name="status[<?= $student->id ?>]" id="present_<?= $student->id ?>" value="present" autocomplete="off" <?= $isPresent ? 'checked' : '' ?>>
                                                    <label class="btn btn-outline-success btn-sm" for="present_<?= $student->id ?>">
                                                        <i class="bi bi-check-lg me-1"></i>Present
                                                    </label>

                                                    <input type="radio" class="btn-check" name="status[<?= $student->id ?>]" id="absent_<?= $student->id ?>" value="absent" autocomplete="off" <?= $isAbsent ? 'checked' : '' ?>>
                                                    <label class="btn btn-outline-danger btn-sm" for="absent_<?= $student->id ?>">
                                                        <i class="bi bi-x-lg me-1"></i>Absent
                                                    </label>

                                                    <input type="radio" class="btn-check" name="status[<?= $student->id ?>]" id="permission_<?= $student->id ?>" value="permission" autocomplete="off" <?= $isPermission ? 'checked' : '' ?>>
                                                    <label class="btn btn-outline-warning btn-sm" for="permission_<?= $student->id ?>">
                                                        <i class="bi bi-clock me-1"></i>Permission
                                                    </label>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm reason-input"
                                                       name="reason[<?= $student->id ?>]"
                                                       value="<?= $isPermission ? htmlspecialchars($record->reason ?? '') : '' ?>"
                                                       placeholder="Required for Permission"
                                                       maxlength="500"
                                                       data-student-id="<?= $student->id ?>"
                                                       <?= $isPermission ? 'required' : 'disabled' ?>>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
