<header class="topbar">
    <nav class="navbar navbar-expand navbar-light bg-white shadow-sm">
        <div class="container-fluid">
            <button class="btn btn-link sidebar-toggle" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>

            <div class="navbar-brand ms-3">
                <i class="bi bi-people-fill text-primary me-2"></i>
                <strong>Student Attendance</strong>
            </div>

            <div class="ms-auto d-flex align-items-center gap-3">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-calendar3 me-1"></i>
                        <?= DateHelper::format(DateHelper::today(), 'l, F j, Y') ?>
                    </button>
                </div>
            </div>
        </div>
    </nav>
</header>