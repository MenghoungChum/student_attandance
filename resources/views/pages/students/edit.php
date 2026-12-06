<?php include __DIR__ . '/../../components/alert.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Edit Student</h1>
    <a href="<?= url('/students') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>
        Back to List
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="<?= url("/students/{$student->id}") ?>" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label for="student_name" class="form-label">Student Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="student_name" name="student_name" 
                       value="<?= htmlspecialchars(old('student_name', $student->studentName)) ?>" required maxlength="150">
                <?php if (isset($errors['student_name'])): ?>
                    <div class="form-text text-danger"><?= htmlspecialchars($errors['student_name']) ?></div>
                <?php endif; ?>
                <div class="invalid-feedback">Please enter a valid student name</div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= url('/students') ?>" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>
                    Update Student
                </button>
            </div>
        </form>
    </div>
</div>