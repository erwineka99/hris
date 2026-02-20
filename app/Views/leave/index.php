<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white font-weight-bold">Apply For Leave</div>
            <div class="card-body">
                <form id="leave-form">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Leave Type</label>
                            <select name="leave_type_id" id="leave_type_id" class="form-select">
                                <?php foreach ($leave_types as $lt) : ?>
                                    <option value="<?= $lt['id'] ?>"><?= $lt['type_name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Total Days</label>
                            <input type="number" name="total_days" id="total_days" class="form-control" readonly>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>End Date</label>
                            <input type="date" name="end_date" id="end_date" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Reason</label>
                        <textarea name="reason" class="form-control" rows="3" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Submit Request</button>
                    <a href="/admin/dashboard" class="btn btn-light">Back</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // Hitung otomatis total hari menggunakan jQuery
        $('#start_date, #end_date').on('change', function() {
            let start = new Date($('#start_date').val());
            let end = new Date($('#end_date').val());

            if (start && end && end >= start) {
                let diff = Math.floor((end - start) / (1000 * 60 * 60 * 24)) + 1;
                $('#total_days').val(diff);
            } else {
                $('#total_days').val(0);
            }
        });

        // Submit via AJAX
        $('#leave-form').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: '/admin/leave/store',
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    if (res.status === 'error') {
                        Swal.fire('Error!', res.message, 'error');
                    } else {
                        Swal.fire('Success!', res.message, 'success').then(() => {
                            window.location.href = '/admin/dashboard';
                        });
                    }

                },
                error: function(res) {
                    Swal.fire('Error!', 'Something went wrong ' + res.message, 'error');
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>