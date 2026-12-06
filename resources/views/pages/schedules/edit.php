<?php include __DIR__ . '/../../components/alert.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Edit Schedule</h1>
    <a href="<?= url('/schedules') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>
        Back to List
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="<?= url("/schedules/{$schedule->id}") ?>" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="subject_id" class="form-label">Subject <span class="text-danger">*</span></label>
                    <select class="form-select" id="subject_id" name="subject_id" required>
                        <option value="">Select Subject</option>
                        <?php foreach ($subjects as $subject): ?>
                            <option value="<?= $subject->id ?>" <?= old('subject_id', $schedule->subjectId) == $subject->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($subject->subjectCode) ?> - <?= htmlspecialchars($subject->subjectName) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['subject_id'])): ?>
                        <div class="form-text text-danger"><?= htmlspecialchars($errors['subject_id']) ?></div>
                    <?php endif; ?>
                    <div class="invalid-feedback">Please select a subject</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="day_of_week" class="form-label">Day of Week <span class="text-danger">*</span></label>
                    <select class="form-select" id="day_of_week" name="day_of_week" required>
                        <option value="">Select Day</option>
                        <?php foreach (DateHelper::getWeekDays() as $value => $label): ?>
                            <option value="<?= $value ?>" <?= old('day_of_week', $schedule->dayOfWeek->value) === $value ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['day_of_week'])): ?>
                        <div class="form-text text-danger"><?= htmlspecialchars($errors['day_of_week']) ?></div>
                    <?php endif; ?>
                    <div class="invalid-feedback">Please select a day</div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="start_time" class="form-label">Start Time <span class="text-danger">*</span></label>
                    <input type="time" class="form-control" id="start_time" name="start_time" 
                           value="<?= htmlspecialchars(old('start_time', $schedule->startTime)) ?>" required>
                    <?php if (isset($errors['start_time'])): ?>
                        <div class="form-text text-danger"><?= htmlspecialchars($errors['start_time']) ?></div>
                    <?php endif; ?>
                    <div class="invalid-feedback">Please enter a valid start time</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="end_time" class="form-label">End Time <span class="text-danger">*</span></label>
                    <input type="time" class="form-control" id="end_time" name="end_time" 
                           value="<?= htmlspecialchars(old('end_time', $schedule->endTime)) ?>" required>
                    <?php if (isset($errors['end_time'])): ?>
                        <div class="form-text text-danger"><?= htmlspecialchars($errors['end_time']) ?></div>
                    <?php endif; ?>
                    <div class="invalid-feedback">Please enter a valid end time</div>
                </div>
            </div>

            <div class="mb-3">
                <label for="room" class="form-label">Room</label>
                <input type="text" class="form-control" id="room" name="room" 
                       value="<?= htmlspecialchars(old('room', $schedule->room ?? '')) ?>" maxlength="50" placeholder="e.g., Room 101, Lab A">
                <?php if (isset($errors['room'])): ?>
                    <div class="form-text text-danger"><?= htmlspecialchars($errors['room']) ?></div>
                <?php endif; ?>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= url('/schedules') ?>" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>
                    Update Schedule
                </button>
            </div>
        </form>
    </div>
</div>