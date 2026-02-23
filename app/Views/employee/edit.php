<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <h4 class="mb-0">Edit Employee</h4>
    <p class="text-muted small">Update master data and account settings.</p>
</div>

<?php if (session()->has('errors')) : ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            <?php foreach (session('errors') as $error) : ?>
                <li><?= $error ?></li>
            <?php endforeach ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif ?>

<form action="<?= site_url('admin/employee/update/' . $employee['id']) ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="_method" value="PUT">

    <div class="row">
        <!-- Master Data -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-person me-2"></i>Master Data</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">NIK</label>
                        <input type="text" name="nik" class="form-control" value="<?= old('nik', $employee['nik']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="<?= old('full_name', $employee['full_name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. HP <span class="text-muted small fw-normal">(Optional)</span></label>
                        <input type="text" name="phone" class="form-control" value="<?= old('phone', $employee['phone'] ?? '') ?>" placeholder="e.g. 081234567890">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat <span class="text-muted small fw-normal">(Optional)</span></label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Alamat lengkap"><?= old('address', $employee['address'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Position</label>
                        <select name="position_id" class="form-select" required>
                            <option value="">Select Position</option>
                            <?php foreach ($positions as $pos) : ?>
                                <option value="<?= $pos['id'] ?>" <?= (old('position_id', $employee['position_id']) == $pos['id']) ? 'selected' : '' ?>>
                                    <?= esc($pos['position_name']) ?> (<?= esc($pos['department']) ?>)
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Joined Date</label>
                        <input type="date" name="joined_date" class="form-control" value="<?= old('joined_date', $employee['joined_date']) ?>" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- Account Settings -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold text-success"><i class="bi bi-shield-lock me-2"></i>System Account</h6>
                </div>
                <div class="card-body">
                    <?php if ($user) : ?>
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="<?= old('username', $user->username) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?= old('email', $user->email) ?>" disabled>
                            <div class="form-text text-muted small">Email cannot be changed here.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Leave empty to keep current password">
                            <div class="form-text small">Minimum 8 characters. Leave blank to keep current password.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Access Level (Role)</label>
                            <select name="role" class="form-select" required>
                                <option value="staff" <?= (old('role', $role) == 'staff') ? 'selected' : '' ?>>Staff</option>
                                <option value="manager" <?= (old('role', $role) == 'manager') ? 'selected' : '' ?>>Manager</option>
                                <option value="owner" <?= (old('role', $role) == 'owner') ? 'selected' : '' ?>>Owner / Admin</option>
                            </select>
                        </div>
                    <?php else : ?>
                        <div class="alert alert-warning mb-0">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            No login account linked to this employee.
                        </div>
                        <input type="hidden" name="role" value="staff">
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>

    <div class="text-end">
        <a href="<?= site_url('admin/employee') ?>" class="btn btn-light px-4 me-2">Cancel</a>
        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
    </div>
</form>

<?= $this->endSection() ?>