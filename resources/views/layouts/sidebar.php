<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h5 class="mb-0">
            <i class="bi bi-people-fill me-2"></i>
            Menu
        </h5>
    </div>

    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= ($currentRoute ?? '') === '/' || ($currentRoute ?? '') === '/dashboard' ? 'active' : '' ?>" href="<?= url('/dashboard') ?>">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?= str_starts_with($currentRoute ?? '', '/students') ? 'active' : '' ?>" href="<?= url('/students') ?>">
                    <i class="bi bi-people me-2"></i>
                    Students
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= str_starts_with($currentRoute ?? '', '/subjects') ? 'active' : '' ?>" href="<?= url('/subjects') ?>">
                    <i class="bi bi-book me-2"></i>
                    Subjects
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= str_starts_with($currentRoute ?? '', '/schedules') ? 'active' : '' ?>" href="<?= url('/schedules') ?>">
                    <i class="bi bi-calendar-week me-2"></i>
                    Schedules
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= str_starts_with($currentRoute ?? '', '/attendance') ? 'active' : '' ?>" href="<?= url('/attendance') ?>">
                    <i class="bi bi-check2-square me-2"></i>
                    Attendance
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= str_starts_with($currentRoute ?? '', '/reports') ? 'active' : '' ?>" href="<?= url('/reports') ?>">
                    <i class="bi bi-graph-up me-2"></i>
                    Reports
                </a>
            </li>
        </ul>
    </nav>
</aside>

<div class="sidebar-overlay" id="sidebarOverlay"></div>