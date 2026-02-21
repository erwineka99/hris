<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">KPI History: <span class="text-primary"><?= $employee['full_name'] ?></span></h4>
        <small class="text-muted">Performance tracking for all periods.</small>
    </div>
    <a href="<?= site_url('admin/kpi') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Period</th>
                        <th class="text-center">Total Score (Weighted)</th>
                        <th>Grade</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($history)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-clipboard-x display-4 d-block mb-3"></i>
                                    No KPI records found for this employee.
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($history as $h): ?>
                            <tr>
                                <td>
                                    <strong><?= date('F', mktime(0, 0, 0, $h['period_month'], 1)) ?></strong>
                                    <span class="text-muted ms-1"><?= $h['period_year'] ?></span>
                                </td>
                                <td class="text-center">
                                    <h5 class="mb-0 fw-bold <?= ($h['total_score'] >= 85) ? 'text-success' : (($h['total_score'] < 60) ? 'text-danger' : 'text-primary') ?>">
                                        <?= number_format($h['total_score'], 2) ?>
                                    </h5>
                                </td>
                                <td>
                                    <?php
                                    if ($h['total_score'] >= 90) echo '<span class="badge bg-success">Outstanding (A)</span>';
                                    elseif ($h['total_score'] >= 80) echo '<span class="badge bg-primary">Good (B)</span>';
                                    elseif ($h['total_score'] >= 70) echo '<span class="badge bg-info text-dark">Average (C)</span>';
                                    else echo '<span class="badge bg-danger">Poor (D)</span>';
                                    ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($h['total_score'] >= 85): ?>
                                        <span class="text-success small fw-bold"><i class="bi bi-patch-check-fill me-1"></i> Bonus Eligible</span>
                                    <?php else: ?>
                                        <span class="text-muted small">Standard</span>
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

<?= $this->endSection() ?>