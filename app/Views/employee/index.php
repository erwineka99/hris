<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">Employee Management</h4>
        <p class="text-muted small mb-0">Manage employee master data and system credentials.</p>
    </div>
    <a href="<?= site_url('admin/employee/create') ?>" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i> Add Employee
    </a>
</div>

<?php if (session()->has('message')) : ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session('message') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="px-4 py-3">NIK & Name</th>
                        <th class="py-3">Position & Dept</th>
                        <th class="py-3">Joined Date</th>
                        <th class="py-3 text-end px-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employees as $emp) : ?>
                        <tr>
                            <td class="px-4">
                                <div class="fw-bold"><?= esc($emp['full_name']) ?></div>
                                <div class="text-muted small"><?= esc($emp['nik']) ?></div>
                            </td>
                            <td>
                                <div><?= esc($emp['position_name']) ?></div>
                                <div class="badge bg-light text-dark border fw-normal"><?= esc($emp['department']) ?></div>
                            </td>
                            <td><?= date('d M Y', strtotime($emp['joined_date'])) ?></td>
                            <td class="text-end px-4">
                                <a href="<?= site_url('admin/employee/edit/' . $emp['id']) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>