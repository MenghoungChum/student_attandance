<?php include __DIR__ . '/../../components/alert.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Subjects</h1>
    <a href="<?= url('/subjects/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>
        Add Subject
    </a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-8">
                <input type="text" name="search" class="form-control" placeholder="Search subjects..." value="<?= htmlspecialchars($search ?? '') ?>">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary flex-fill">
                    <i class="bi bi-search me-2"></i>
                    Search
                </button>
                <?php if (!empty($search)): ?>
                    <a href="<?= url('/subjects') ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise me-2"></i>
                        Refresh
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($subjects)): ?>
            <div class="text-center py-5">
                <i class="bi bi-book fs-1 text-muted"></i>
                <h5 class="mt-3 text-muted">No subjects found</h5>
                <p class="text-muted">Click "Add Subject" to create your first subject</p>
                <a href="<?= url('/subjects/create') ?>" class="btn btn-primary mt-2">
                    <i class="bi bi-plus-circle me-2"></i>
                    Add Subject
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($subjects as $subject): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-secondary"><?= htmlspecialchars($subject->subjectCode) ?></span>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($subject->subjectName) ?></strong>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= url("/subjects/{$subject->id}/edit") ?>" class="btn btn-outline-secondary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="<?= url("/subjects/{$subject->id}/delete") ?>" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this subject?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="card-footer bg-white border-0">
                <?php include __DIR__ . '/../../components/pagination.php'; ?>
            </div>
        <?php endif; ?>
    </div>
</div>