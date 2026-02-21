<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>

<div class="row mb-5">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Bonus Ceiling Settings</h4>
                <small class="text-muted">Manage maximum bonus amount for each position per year.</small>
            </div>
            <div class="d-flex gap-2">
                <form action="<?= site_url('admin/bonus') ?>" method="GET" class="d-flex gap-2">
                    <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                        <?php
                        $curr = date('Y');
                        for ($y = $curr + 1; $y >= $curr - 1; $y--): ?>
                            <option value="<?= $y ?>" <?= ($y == $year) ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </form>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalCeiling">
                    <i class="bi bi-plus-circle me-1"></i> Set New Ceiling
                </button>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Department</th>
                                <th>Position Name</th>
                                <th class="text-end">Max Bonus (Plafon)</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($ceilings)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">No ceilings defined for year <?= $year ?>.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($ceilings as $c): ?>
                                    <tr>
                                        <td><span class="badge bg-light text-dark border"><?= $c['department'] ?></span></td>
                                        <td class="fw-bold"><?= $c['position_name'] ?></td>
                                        <td class="text-end fw-bold text-success">
                                            Rp <?= number_format($c['amount'], 0, ',', '.') ?>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-light btn-sm btn-edit-ceiling"
                                                data-id="<?= $c['id'] ?>"
                                                data-pos="<?= $c['position_id'] ?>"
                                                data-amt="<?= (int)$c['amount'] ?>">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Length of Service Rules -->
    <div class="col-md-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Service Rules</h4>
            <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalRule">
                <i class="bi bi-plus-circle me-1"></i> Add Rule
            </button>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Bonus Multiplier by Tenure</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th>Years of Service</th>
                                <th>Multiplier</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($service_rules)): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted small">No rules defined.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($service_rules as $rule): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold small"><?= $rule['min_years'] ?> - <?= $rule['max_years'] ?: '∞' ?> Years</div>
                                            <small class="text-muted"><?= $rule['description'] ?></small>
                                        </td>
                                        <td class="fw-bold text-primary"><?= $rule['multiplier'] ?>x</td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-light btn-edit-rule"
                                                    data-id="<?= $rule['id'] ?>"
                                                    data-min="<?= $rule['min_years'] ?>"
                                                    data-max="<?= $rule['max_years'] ?>"
                                                    data-mult="<?= $rule['multiplier'] ?>"
                                                    data-desc="<?= $rule['description'] ?>">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button class="btn btn-light text-danger btn-delete-rule" data-id="<?= $rule['id'] ?>">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="alert alert-info mt-3 small">
            <i class="bi bi-info-circle me-1"></i> <strong>Formula:</strong><br>
            Final Bonus = (KPI Score / 100) x Plafon x Service Multiplier
        </div>
    </div>
</div>

<!-- Modal Ceiling -->
<div class="modal fade" id="modalCeiling" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Set Bonus Ceiling</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-ceiling">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Year Period</label>
                        <input type="number" name="period_year" class="form-control" value="<?= $year ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Position</label>
                        <select name="position_id" id="position_id" class="form-select" required>
                            <option value="">-- Select Position --</option>
                            <?php foreach ($positions as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= $p['position_name'] ?> (<?= $p['department'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Maximum Bonus Amount (IDR)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="amount" id="amount" class="form-control" placeholder="e.g. 10000000" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="btn-save-ceiling">Save Ceiling</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Service Rule -->
<div class="modal fade" id="modalRule" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Service Rule Mapping</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-rule">
                <?= csrf_field() ?>
                <input type="hidden" name="rule_id" id="rule_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Min Years</label>
                            <input type="number" name="min_years" id="min_years" class="form-control" required min="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Max Years</label>
                            <input type="number" name="max_years" id="max_years" class="form-control" placeholder="Blank for ∞">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bonus Multiplier</label>
                        <div class="input-group">
                            <input type="number" step="0.01" name="multiplier" id="multiplier" class="form-control" placeholder="e.g. 1.0" required>
                            <span class="input-group-text">x</span>
                        </div>
                        <small class="text-muted">1.0 = Default, 0.5 = Half, 1.2 = +20%</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <input type="text" name="description" id="description" class="form-control" placeholder="e.g. Junior, Senior" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="btn-save-rule">Save Rule</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // Ceiling Logic
        $('.btn-edit-ceiling').on('click', function() {
            $('#position_id').val($(this).data('pos'));
            $('#amount').val($(this).data('amt'));
            $('#modalCeiling').modal('show');
        });

        $('#form-ceiling').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#btn-save-ceiling');
            btn.prop('disabled', true).text('Saving...');
            $.ajax({
                url: '<?= site_url('admin/bonus/store') ?>',
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire('Success!', res.message, 'success').then(() => window.location.reload());
                }
            });
        });

        // Rule Logic
        $('.btn-edit-rule').on('click', function() {
            $('#rule_id').val($(this).data('id'));
            $('#min_years').val($(this).data('min'));
            $('#max_years').val($(this).data('max'));
            $('#multiplier').val($(this).data('mult'));
            $('#description').val($(this).data('desc'));
            $('#modalRule').modal('show');
        });

        $('#form-rule').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#btn-save-rule');
            btn.prop('disabled', true).text('Saving...');
            $.ajax({
                url: '<?= site_url('admin/bonus/storeRule') ?>',
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire('Success!', res.message, 'success').then(() => window.location.reload());
                }
            });
        });

        $('.btn-delete-rule').on('click', function() {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: "This rule will be removed!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= site_url('admin/bonus/deleteRule/') ?>' + id,
                        type: 'GET',
                        success: function(res) {
                            Swal.fire('Deleted!', res.message, 'success').then(() => window.location.reload());
                        }
                    });
                }
            });
        });

        // Reset modals
        $('.modal').on('hidden.bs.modal', function() {
            $(this).find('form')[0].reset();
            $('#rule_id').val('');
        });
    });
</script>
<?= $this->endSection() ?>