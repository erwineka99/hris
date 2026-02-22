<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></li>
        <li class="breadcrumb-item active">Input KPI</li>
    </ol>
</nav>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">KPI Evaluation: <span class="text-primary"><?= $employee['full_name'] ?></span></h5>
                <p class="mb-0 text-muted">Position: <span class="fw-medium text-dark"><?= $employee['position_name'] ?></span> | Dept: <span class="fw-medium text-dark"><?= $employee['department'] ?></span></p>
                <small class="text-muted">Fill in the performance scores for the selected period.</small>
            </div>
            <div class="d-flex gap-2">
                <select name="period_month" form="form-kpi-score" class="form-select form-select-sm month-select-w" required>
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?= $m ?>" <?= ($m == date('n')) ? 'selected' : '' ?>>
                            <?= date('F', mktime(0, 0, 0, $m, 1)) ?>
                        </option>
                    <?php endfor; ?>
                </select>
                <select name="period_year" form="form-kpi-score" class="form-select form-select-sm" required>
                    <?php
                    $currentYear = date('Y');
                    for ($y = $currentYear; $y >= $currentYear - 1; $y--):
                    ?>
                        <option value="<?= $y ?>"><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
    </div>
    <div class="card-body">
        <form id="form-kpi-score">
            <?= csrf_field() ?>
            <input type="hidden" name="employee_id" value="<?= $employee['id'] ?>">

            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="40%">Indicator Name</th>
                        <th width="20%" class="text-center">Weight (%)</th>
                        <th width="40%">Score (0-100)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($indicators)): ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">No KPI Indicators found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($indicators as $ind): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= $ind['indicator_name'] ?></div>
                                    <small class="text-muted">Standard assessment</small>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary rounded-pill weight-val" data-weight="<?= $ind['weight_percentage'] ?>">
                                        <?= $ind['weight_percentage'] ?>%
                                    </span>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input type="number"
                                            name="scores[<?= $ind['id'] ?>]"
                                            class="form-control kpi-input"
                                            placeholder="0-100"
                                            min="0" max="100"
                                            data-indicator-id="<?= $ind['id'] ?>"
                                            required>
                                        <span class="input-group-text bg-white">
                                            <i class="bi bi-pencil-square text-muted"></i>
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot class="table-group-divider">
                    <tr class="bg-light">
                        <td colspan="2" class="text-end fw-bold">TOTAL FINAL SCORE (Weighted):</td>
                        <td>
                            <h4 class="mb-0 text-primary" id="final-score-display">0.00</h4>
                            <small class="text-muted">Target: > 85.00 for Bonus</small>
                        </td>
                    </tr>
                </tfoot>
            </table>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="/admin/dashboard" class="btn btn-light">Cancel</a>
                <button type="submit" class="btn btn-primary px-4" id="btn-save">
                    <i class="bi bi-save me-2"></i>Save Evaluation
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // FUNGSI AUTO-CALCULATE
        $('.kpi-input').on('input', function() {
            let totalWeightedScore = 0;

            $('.kpi-input').each(function() {
                let score = parseFloat($(this).val()) || 0;
                let weight = parseFloat($(this).closest('tr').find('.weight-val').data('weight')) || 0;
                totalWeightedScore += (score * weight) / 100;
            });

            $('#final-score-display').text(totalWeightedScore.toFixed(2));

            if (totalWeightedScore >= 85) {
                $('#final-score-display').removeClass('text-primary text-danger').addClass('text-success');
            } else if (totalWeightedScore < 60) {
                $('#final-score-display').removeClass('text-primary text-success').addClass('text-danger');
            } else {
                $('#final-score-display').removeClass('text-success text-danger').addClass('text-primary');
            }
        });

        $('#form-kpi-score').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#btn-save');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...');

            $.ajax({
                url: '/admin/kpi/store',
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Performance Saved!',
                        text: res.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '/admin/dashboard';
                    });
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Save Evaluation');
                    let errorMsg = 'Something went wrong while saving.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    Swal.fire('Error', errorMsg, 'error');
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>