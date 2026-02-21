<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">KPI Performance Management</h4>
        <small class="text-muted">Select an employee to begin evaluation.</small>
    </div>
    <form action="<?= site_url('admin/kpi') ?>" method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search name or position..." value="<?= $search ?? '' ?>">
        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        <?php if (!empty($search)): ?>
            <a href="<?= site_url('admin/kpi') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
        <?php endif; ?>
    </form>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Employee Name</th>
                    <th>NIK</th>
                    <th>Position</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($employees)): ?>
                    <tr>
                        <td colspan="4" class="text-center py-4">
                            <p class="text-muted mb-0">No active employees found to evaluate.</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($employees as $emp): ?>
                        <tr>
                            <td>
                                <div class="fw-bold"><?= $emp['full_name'] ?></div>
                                <small class="text-muted"><?= $emp['department'] ?></small>
                            </td>
                            <td><?= $emp['nik'] ?></td>
                            <td><?= $emp['position_name'] ?></td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="<?= site_url('admin/kpi/input/' . $emp['id']) ?>" class="btn btn-primary btn-sm">
                                        <i class="bi bi-pencil-square me-1"></i> Evaluate
                                    </a>
                                    <a href="<?= site_url('admin/kpi/history/' . $emp['id']) ?>" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-clock-history me-1"></i> History
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>