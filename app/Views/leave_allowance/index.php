<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Employee Leave Quotas</h4>
        <div>
            <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addQuotaModal">
                <i class="bi bi-plus-circle me-1"></i> Assign New Quota
            </button>
            <a href="/admin/dashboard" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Employee Name</th>
                        <th>Leave Type</th>
                        <th>Year</th>
                        <th>Quota</th>
                        <th>Taken</th>
                        <th>Remaining</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allowances as $al): ?>
                        <tr>
                            <td><?= $al['full_name'] ?></td>
                            <td><?= $al['type_name'] ?></td>
                            <td><?= $al['period_year'] ?></td>
                            <td><?= $al['quota'] ?> Days</td>
                            <td><span class="text-danger"><?= $al['taken'] ?></span></td>
                            <td><span class="text-success fw-bold"><?= $al['remaining'] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addQuotaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="form-quota">
                <div class="modal-header">
                    <h5 class="modal-title">Assign Quota</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Employee</label>
                        <select name="employee_id" class="form-select" required>
                            <?php foreach ($employees as $emp): ?>
                                <option value="<?= $emp['id'] ?>"><?= $emp['full_name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Leave Type</label>
                        <select name="leave_type_id" class="form-select" required>
                            <?php foreach ($leave_types as $lt): ?>
                                <option value="<?= $lt['id'] ?>"><?= $lt['type_name'] ?> (Default: <?= $lt['default_quota'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label>Year</label>
                            <input type="number" name="period_year" class="form-control" value="<?= date('Y') ?>" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label>Quota (Days)</label>
                            <input type="number" name="quota" class="form-control" placeholder="Ex: 12" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save Quota</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $('#form-quota').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: '/admin/leave-allowance/store',
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                Swal.fire('Success', res.message, 'success').then(() => location.reload());
            },
            error: function(xhr) {
                Swal.fire('Error', 'Failed to save data. Call Administrator.', 'error');
            }
        });
    });
</script>

<?= $this->endSection() ?>