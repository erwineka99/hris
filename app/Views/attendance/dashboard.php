<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <h6>Total Karyawan</h6>
                    <h3><?= $stats['total'] ?> Orang</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <h6>Hadir (<?= $stats['percent'] ?>%)</h6>
                    <h3><?= $stats['present'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white shadow">
                <div class="card-body">
                    <h6>Terlambat</h6>
                    <h3><?= $stats['late'] ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-7">
            <div class="card shadow">
                <div class="card-header bg-white"><strong>Absensi Terbaru</strong></div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Karyawan</th>
                                <th>Waktu</th>
                                <th>Status</th>
                                <th>Foto</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent as $r): ?>
                            <tr>
                                <td><?= $r['emp_name'] ?></td>
                                <td><?= date('H:i', strtotime($r['clock_in'])) ?></td>
                                <td>
                                    <span class="<?= ($r['status'] == 'Late') ? 'badge-danger' : 'badge-success' ?>">
                                        <?= $r['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($r['filepath']): ?>
                                        <img src="<?= base_url($r['filepath']) ?>" width="40" height="40" class="rounded-circle shadow-sm">
                                    <?php else: ?>
                                        <span class="text-muted">No Photo</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-white"><strong>Sebaran Lokasi Karyawan</strong></div>
                <div class="card-body">
                    <div id="map" style="height: 350px;" class="rounded"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // 1. Inisialisasi Peta berdasarkan Koordinat Kantor di Master Settings
    var officeLat = <?= $office['OFFICE_LAT'] ?? -7.9835 ?>;
    var officeLong = <?= $office['OFFICE_LONG'] ?? 112.6214 ?>;
    var map = L.map('map').setView([officeLat, officeLong], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    // 2. Tandai Kantor
    L.marker([officeLat, officeLong]).addTo(map).bindPopup("<b>Kantor Pusat</b>").openPopup();

    // 3. Plot Lokasi Karyawan (Data dari PHP)
    var employees = <?= json_encode($recent) ?>;
    employees.forEach(function(emp) {
        if(emp.latitude && emp.longitude) {
            L.circleMarker([emp.latitude, emp.longitude], {
                radius: 8,
                fillColor: (emp.status == 'Late') ? "#ff4d4d" : "#28a745",
                color: "#fff",
                weight: 1,
                fillOpacity: 0.8
            }).addTo(map).bindPopup(emp.emp_name + " (" + emp.clock_in + ")");
        }
    });
</script>
<?= $this->endSection() ?>