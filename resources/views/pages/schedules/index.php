<?php include __DIR__ . '/../../components/alert.php'; ?>

<div class="schedules-page">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Class Schedules</h1>
        <a href="<?= url('/schedules/create') ?>" class="btn btn-primary">
            <i class="bi bi-calendar-plus me-2"></i>
            Add Schedule
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Search schedules..." value="<?= htmlspecialchars($search ?? '') ?>">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-fill">
                        <i class="bi bi-search me-2"></i>
                        Search
                    </button>
                    <?php if (!empty($search)): ?>
                        <a href="<?= url('/schedules') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise me-2"></i>
                            Refresh
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm schedules-list-card">
        <div class="card-body p-0 schedules-list-body">
            <?php if (empty($schedules)): ?>
                <div class="text-center py-5 schedules-empty">
                    <i class="bi bi-calendar-week fs-1 text-muted"></i>
                    <h5 class="mt-3 text-muted">No schedules found</h5>
                    <p class="text-muted">Click "Add Schedule" to create your first schedule</p>
                    <a href="<?= url('/schedules/create') ?>" class="btn btn-primary mt-2">
                        <i class="bi bi-calendar-plus me-2"></i>
                        Add Schedule
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive schedules-table-scroll">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Subject</th>
                                <th>Day</th>
                                <th>Time</th>
                                <th>Room</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($schedules as $schedule): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($schedule->getSubjectName() ?? '') ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark"><?= htmlspecialchars($schedule->dayOfWeek->value) ?></span>
                                    </td>
                                    <td>
                                        <?= DateHelper::formatTime($schedule->startTime) ?> - <?= DateHelper::formatTime($schedule->endTime) ?>
                                    </td>
                                    <td><?= htmlspecialchars($schedule->room ?? '-') ?></td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= url("/schedules/{$schedule->id}/edit") ?>" class="btn btn-outline-secondary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="POST" action="<?= url("/schedules/{$schedule->id}/delete") ?>" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this schedule?')">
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
