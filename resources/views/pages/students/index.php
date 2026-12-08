<?php include __DIR__ . '/../../components/alert.php'; ?>

<div class="students-page">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Students</h1>
        <a href="<?= url('/students/create') ?>" class="btn btn-primary">
            <i class="bi bi-person-plus me-2"></i>
            Add Student
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Search students..." value="<?= htmlspecialchars($search ?? '') ?>">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-fill">
                        <i class="bi bi-search me-2"></i>
                        Search
                    </button>
                    <?php if (!empty($search)): ?>
                        <a href="<?= url('/students') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise me-2"></i>
                            Refresh
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm students-list-card">
        <div class="card-body p-0 students-list-body">
            <?php if (empty($students)): ?>
                <div class="text-center py-5 students-empty">
                    <i class="bi bi-people fs-1 text-muted"></i>
                    <h5 class="mt-3 text-muted">No students found</h5>
                    <p class="text-muted">Click "Add Student" to create your first student</p>
                    <a href="<?= url('/students/create') ?>" class="btn btn-primary mt-2">
                        <i class="bi bi-person-plus me-2"></i>
                        Add Student
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive students-table-scroll">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Created</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $rowNo = $pagination['from'] ?? 1; ?>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?= $rowNo++ ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($student->studentName) ?></strong>
                                    </td>
                                    <td class="text-muted small">
                                        <?= DateHelper::format($student->createdAt->format('Y-m-d')) ?>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= url("/students/{$student->id}/edit") ?>" class="btn btn-outline-secondary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="POST" action="<?= url("/students/{$student->id}/delete") ?>" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this student?')">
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
</div>
