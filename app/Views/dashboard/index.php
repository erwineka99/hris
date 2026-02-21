<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-muted small uppercase">Current Year</div>
            <h4 id="stat-year">--</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-muted small uppercase">Pending Leave Requests</div>
            <h4 id="stat-leave" class="text-warning">--</h4>
        </div>
    </div>
    <?php if (!empty($leave_summary)): ?>
        <?php foreach ($leave_summary as $summary): ?>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm text-center p-3 h-100">
                    <div class="text-muted small uppercase"><?= $summary['type_name'] ?></div>
                    <h4 class="mb-0"><?= $summary['remaining'] ?> <small class="text-muted" style="font-size: 0.5em;">Days Left</small></h4>
                    <div class="progress mt-2" style="height: 5px;">
                        <?php
                        $percent = ($summary['quota'] > 0) ? ($summary['remaining'] / $summary['quota']) * 100 : 0;
                        $color = ($percent < 30) ? 'bg-danger' : 'bg-success';
                        ?>
                        <div class="progress-bar <?= $color ?>" style="width: <?= $percent ?>%"></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 text-center py-3">
            <p class="text-muted mb-0">Leave quota has not been initialized for this year.</p>
        </div>
    <?php endif; ?>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5>Profile Summary</h5>
        <hr>
        <div class="row">
            <div class="col-sm-4 text-muted">Full Name</div>
            <div class="col-sm-8">: <?= $user_profile['full_name'] ?? 'Owner System' ?></div>

            <div class="col-sm-4 text-muted">Position</div>
            <div class="col-sm-8">: <?= $user_profile['position_name'] ?? 'N/A' ?></div>

            <div class="col-sm-4 text-muted">NIK</div>
            <div class="col-sm-8">: <?= $user_profile['nik'] ?? '-' ?></div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" id="kpiCard">
    <div class="card-body">
        <h5>KPI Performance Trend</h5>
        <hr>
        <canvas id="kpiChart" height="100"></canvas>
    </div>
</div>

<div class="alert alert-info border-0 shadow-sm">
    <i class="bi bi-info-circle-fill me-2"></i>
    <strong>Notice:</strong> Bonus calculations for period <?= date('Y') ?> are currently in progress.
    Please contact your manager for KPI details.
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        // Load Dynamic Stats (already there)
        $.ajax({
            url: '<?= site_url('/admin/get_stats') ?>', // Menggunakan site_url() untuk keamanan
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                $('#stat-year').text(res.current_year);
                $('#stat-leave').text(res.pending_leave);
            }
        });

        // --- Chart.js Renderr ---
        <?php if (isset($kpi_labels) && isset($kpi_scores)): ?>
            const ctx = document.getElementById('kpiChart').getContext('2d');
            const kpiChart = new Chart(ctx, {
                type: 'line', // Jenis grafik: garis
                data: {
                    labels: <?= json_encode($kpi_labels) ?>, // Ambil dari Controller
                    datasets: [{
                        label: 'Your KPI Score',
                        data: <?= json_encode($kpi_scores) ?>, // Ambil dari Controller
                        borderColor: 'rgba(75, 192, 192, 1)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        tension: 0.4, // Untuk garis lebih halus
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false // Sembunyikan legend jika hanya 1 dataset
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100 // Batas atas skor KPI
                        }
                    }
                }
            });
        <?php endif; ?>
        // --- End Chart.js ---
    });
</script>
<?= $this->endSection() ?>