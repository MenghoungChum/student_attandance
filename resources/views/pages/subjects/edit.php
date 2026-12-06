<?php include __DIR__ . '/../../components/alert.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Edit Subject</h1>
    <a href="<?= url('/subjects') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>
        Back to List
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="<?= url("/subjects/{$subject->id}") ?>" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="subject_name" class="form-label">Subject Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="subject_name" name="subject_name" 
                           value="<?= htmlspecialchars(old('subject_name', $subject->subjectName)) ?>" required maxlength="150">
                    <?php if (isset($errors['subject_name'])): ?>
                        <div class="form-text text-danger"><?= htmlspecialchars($errors['subject_name']) ?></div>
                    <?php endif; ?>
                    <div class="invalid-feedback">Please enter a valid subject name</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="subject_code" class="form-label">Subject Code <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="subject_code" name="subject_code" 
                           value="<?= htmlspecialchars(old('subject_code', $subject->subjectCode)) ?>" required maxlength="30" style="text-transform: uppercase;">
                    <?php if (isset($errors['subject_code'])): ?>
                        <div class="form-text text-danger"><?= htmlspecialchars($errors['subject_code']) ?></div>
                    <?php endif; ?>
                    <div class="invalid-feedback">Please enter a valid subject code</div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= url('/subjects') ?>" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>
                    Update Subject
                </button>
            </div>
        </form>
    </div>
</div>