<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Pending Leave Requests</h5>
            <a href="/admin/dashboard" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
        </div>
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Employee</th>
                        <th>Type</th>
                        <th>Dates</th>
                        <th>Days</th>
                        <th>Reason</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($requests)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No pending requests.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($requests as $req): ?>
                        <tr id="row-<?= $req['id'] ?>">
                            <td>
                                <strong><?= $req['full_name'] ?></strong><br>
                                <small class="text-muted"><?= $req['nik'] ?></small>
                            </td>
                            <td><span class="badge bg-info text-dark"><?= $req['leave_type_name'] ?></span></td>
                            <td><?= $req['start_date'] ?> to <?= $req['end_date'] ?></td>
                            <td><?= $req['total_days'] ?> Days</td>
                            <td><?= $req['reason'] ?></td>
                            <td>
                                <button class="btn btn-success btn-sm btn-approve" data-id="<?= $req['id'] ?>">
                                    <i class="bi bi-check-lg"></i> Approve
                                </button>
                                <button class="btn btn-danger btn-sm btn-reject" data-id="<?= $req['id'] ?>">
                                    <i class="bi bi-x-lg"></i> Reject
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('.btn-approve, .btn-reject').on('click', function() {
            const id = $(this).data('id');
            const status = $(this).hasClass('btn-approve') ? 'approved' : 'rejected';
            const color = status === 'approved' ? '#198754' : '#dc3545';

            Swal.fire({
                title: `Are you sure to ${status}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: color,
                confirmButtonText: 'Yes, proceed!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/admin/leave/approve',
                        type: 'POST',
                        data: {
                            id: id,
                            status: status
                        },
                        success: function(res) {
                            Swal.fire('Updated!', res.message, 'success');
                            $(`#row-${id}`).fadeOut(); // Menghilangkan baris setelah diproses
                        }
                    });
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>