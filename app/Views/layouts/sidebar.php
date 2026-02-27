<div class="list-group shadow-sm sidebar-menu">
    <a href="<?= site_url('admin/dashboard') ?>" class="list-group-item list-group-item-action <?= (uri_string() == 'admin/dashboard') ? 'active' : '' ?>">
        <i class="bi bi-speedometer2 me-2"></i> Dashboard
    </a>
    <a href="<?= site_url('admin/account/profile') ?>" class="list-group-item list-group-item-action <?= (uri_string() == 'admin/account/profile') ? 'active' : '' ?>">
        <i class="bi bi-person-gear me-2"></i> My Profile
    </a>
    <a href="<?= site_url('admin/attendance') ?>" class="list-group-item list-group-item-action <?= (strpos(uri_string(), 'admin/attendance') !== false) ? 'active' : '' ?>">
        <i class="bi bi-calendar-check me-2"></i> Attendance
    </a>
    <?php if (auth()->user()->inGroup('manager', 'staff')): ?>
        <a href="<?= site_url('admin/leave') ?>" class="list-group-item list-group-item-action <?= (uri_string() == 'admin/leave') ? 'active' : '' ?>">
            <i class="bi bi-calendar-event me-2"></i> My Leave Request
        </a>
    <?php endif; ?>

    <?php if (!auth()->user()->inGroup('staff')): ?>
        <div class="list-group-item bg-light small fw-bold text-muted text-uppercase">Management</div>
        <a href="<?= site_url('admin/leave/manage') ?>" class="list-group-item list-group-item-action <?= (uri_string() == 'admin/leave/manage') ? 'active' : '' ?>">
            <i class="bi bi-check2-square me-2"></i> Approve Requests
        </a>
        <a href="<?= site_url('admin/kpi') ?>" class="list-group-item list-group-item-action <?= (strpos(uri_string(), 'admin/kpi') !== false) ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-line me-2"></i> KPI Input
        </a>

    <?php endif; ?>

    <?php if (auth()->user()->inGroup('owner')): ?>
        <div class="list-group-item bg-light small fw-bold text-muted text-uppercase">Administration</div>
         <a href="<?= site_url('admin/attend-dashboard') ?>" class="list-group-item list-group-item-action <?= (uri_string() == 'admin/attend-dashboard') ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-line me-2"></i> Attendance Dashboard
        </a>
        <a href="<?= site_url('admin/leave-allowance') ?>" class="list-group-item list-group-item-action <?= (uri_string() == 'admin/leave-allowance') ? 'active' : '' ?>">
            <i class="bi bi-shield-lock me-2"></i> Set Leave Allowance
        </a>
        <a href="<?= site_url('admin/bonus') ?>" class="list-group-item list-group-item-action <?= (uri_string() == 'admin/bonus') ? 'active' : '' ?>">
            <i class="bi bi-cash-stack me-2"></i> Bonus Settings
        </a>
        <a href="<?= site_url('admin/bonus/calculate') ?>" class="list-group-item list-group-item-action <?= (uri_string() == 'admin/bonus/calculate') ? 'active' : '' ?>">
            <i class="bi bi-calculator me-2"></i> Calculate Bonus
        </a>
        <a href="<?= site_url('admin/employee') ?>" class="list-group-item list-group-item-action <?= (strpos(uri_string(), 'admin/employee') !== false) ? 'active' : '' ?>">
            <i class="bi bi-people me-2"></i> Master Karyawan
        </a>
        <a href="<?= site_url('admin/audit-logs') ?>" class="list-group-item list-group-item-action <?= (uri_string() == 'admin/audit-logs') ? 'active' : '' ?>">
            <i class="bi bi-journal-text me-2"></i> Activity Logs
        </a>
    <?php endif; ?>
</div>