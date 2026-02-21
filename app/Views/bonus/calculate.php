<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">Bonus Calculation (<?= $year ?>)</h4>
        <small class="text-muted">Generate and approve bonuses based on KPI and Tenure.</small>
    </div>
    <div class="d-flex gap-2">
        <form action="<?= site_url('admin/bonus/calculate') ?>" method="GET" class="d-flex gap-2">
            <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php
                $curr = date('Y');
                for ($y = $curr; $y >= $curr - 2; $y--): ?>
                    <option value="<?= $y ?>" <?= ($y == $year) ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </form>
        <button class="btn btn-primary btn-sm" id="btn-run-calc">
            <i class="bi bi-cpu me-1"></i> Calculate All
        </button>
        <?php if (!empty($calculations)): ?>
            <button class="btn btn-success btn-sm" id="btn-approve-all">
                <i class="bi bi-check-all me-1"></i> Approve All
            </button>
            <a href="<?= site_url('admin/bonus/export/' . $year) ?>" class="btn btn-outline-success btn-sm">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Employee</th>
                        <th class="text-center">Avg KPI</th>
                        <th class="text-end">Base Ceiling</th>
                        <th class="text-end">Final Bonus</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($calculations)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                No calculations found for <?= $year ?>. <br>
                                Please click <strong>Calculate All</strong> to generate.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($calculations as $c): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= $c['full_name'] ?></div>
                                    <small class="text-muted"><?= $c['position_name'] ?> - <?= $c['department'] ?></small>
                                </td>
                                <td class="text-center fw-bold">
                                    <span class="badge <?= $c['final_kpi_score'] >= 85 ? 'bg-success' : ($c['final_kpi_score'] >= 75 ? 'bg-warning text-dark' : 'bg-danger') ?>">
                                        <?= number_format($c['final_kpi_score'], 1) ?>%
                                    </span>
                                </td>
                                <td class="text-end text-muted small">
                                    Rp <?= number_format($c['base_ceiling_amount'], 0, ',', '.') ?>
                                </td>
                                <td class="text-end fw-bold text-primary">
                                    Rp <?= number_format($c['amount_received'], 0, ',', '.') ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($c['status'] == 'pending'): ?>
                                        <div class="d-flex justify-content-center gap-2">
                                            <span class="badge bg-secondary">Pending Approval</span>
                                            <button class="btn btn-outline-success btn-xs p-1 lh-1 btn-approve-single" data-id="<?= $c['id'] ?>" title="Approve this one">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <div class="d-flex justify-content-center gap-2">
                                            <span class="badge bg-info text-dark">Approved</span>
                                            <a href="<?= site_url('admin/bonus/slip/' . $c['id']) ?>" class="btn btn-light btn-xs p-1 lh-1" target="_blank" title="View Slip">
                                                <i class="bi bi-file-earmark-pdf text-danger"></i>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 alert alert-warning border-0 shadow-sm d-flex">
    <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
    <div>
        <h6 class="fw-bold mb-1">Calculation Logic Notice:</h6>
        <p class="mb-0 small">
            - Bonus is calculated by: <strong>(Avg. KPI Score / 100) x Position Ceiling x Tenure Multiplier</strong>.<br>
            - Karyawan without any KPI records for this year will be skipped.<br>
            - Karyawan without a defined Ceiling for their position will be skipped.
        </p>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('#btn-run-calc').on('click', function() {
            Swal.fire({
                title: 'Start Calculation?',
                text: "This will calculate/update bonus for all active employees in <?= $year ?>.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd',
                confirmButtonText: 'Yes, start computing',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return $.ajax({
                        url: '<?= site_url('admin/bonus/run-calculation') ?>',
                        type: 'POST',
                        data: {
                            year: '<?= $year ?>',
                            <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                        }
                    }).catch(error => {
                        Swal.showValidationMessage(`Request failed: ${error}`);
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed && result.value.status === 'success') {
                    Swal.fire('Completed!', result.value.message, 'success').then(() => window.location.reload());
                }
            });
        });

        $('#btn-approve-all').on('click', function() {
            Swal.fire({
                title: 'Approve All Calculations?',
                text: "This will lock all pending bonus records for <?= $year ?>.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                confirmButtonText: 'Yes, Approve Now',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= site_url('admin/bonus/approve') ?>',
                        type: 'POST',
                        data: {
                            year: '<?= $year ?>',
                            <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                        },
                        success: function(res) {
                            Swal.fire('Approved!', res.message, 'success').then(() => window.location.reload());
                        }
                    });
                }
            });
        });

        // Individual Approval
        $('.btn-approve-single').on('click', function() {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Approve this calculation?',
                text: "Confirm bonus for this specific employee.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                confirmButtonText: 'Yes, Approve',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= site_url('admin/bonus/approve') ?>',
                        type: 'POST',
                        data: {
                            year: '<?= $year ?>',
                            id: id,
                            <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                        },
                        success: function(res) {
                            Swal.fire('Approved!', res.message, 'success').then(() => window.location.reload());
                        }
                    });
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>