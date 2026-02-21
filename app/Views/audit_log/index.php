<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">System Audit Logs</h4>
        <small class="text-muted">Track all administrative actions and data changes.</small>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Time</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Table</th>
                        <th>Details</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No logs recorded yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td class="small text-muted">
                                    <?= date('d M Y', strtotime($log['created_at'])) ?><br>
                                    <span class="fw-bold"><?= date('H:i:s', strtotime($log['created_at'])) ?></span>
                                </td>
                                <td>
                                    <div class="fw-bold"><?= $log['full_name'] ?? 'System / Unknown' ?></div>
                                    <small class="text-muted">@<?= $log['username'] ?? 'guest' ?></small>
                                </td>
                                <td>
                                    <?php
                                    $badgeClass = 'bg-secondary';
                                    if (strpos($log['action'], 'CREATE') !== false) $badgeClass = 'bg-success';
                                    if (strpos($log['action'], 'UPDATE') !== false) $badgeClass = 'bg-warning text-dark';
                                    if (strpos($log['action'], 'DELETE') !== false) $badgeClass = 'bg-danger';
                                    if (strpos($log['action'], 'APPROVE') !== false) $badgeClass = 'bg-info text-dark';
                                    ?>
                                    <span class="badge <?= $badgeClass ?> small">
                                        <?= str_replace('_', ' ', $log['action']) ?>
                                    </span>
                                </td>
                                <td class="small text-uppercase text-muted"><?= $log['table_name'] ?></td>
                                <td class="small" style="max-width: 300px; white-space: normal;">
                                    <?= $log['details'] ?>
                                    <?php if ($log['record_id']): ?>
                                        <span class="text-muted">(ID: <?= $log['record_id'] ?>)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small text-muted"><?= $log['ip_address'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>