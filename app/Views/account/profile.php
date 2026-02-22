<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0"><i class="bi bi-person-circle me-2"></i>Account Information</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="150" class="text-muted small text-uppercase">Username</th>
                            <td><strong><?= $user->username ?></strong></td>
                        </tr>
                        <tr>
                            <th class="text-muted small text-uppercase">Email</th>
                            <td><?= $user->email ?></td>
                        </tr>
                        <tr>
                            <th class="text-muted small text-uppercase">Role</th>
                            <td><span class="badge bg-primary"><?= strtoupper($user->getGroups()[0] ?? 'staff') ?></span></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0"><i class="bi bi-shield-lock me-2"></i>Change Password</h5>
                </div>
                <div class="card-body">
                    <form id="form-update-password">
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-control" required>
                            <div class="form-text">Min. 8 characters, include numbers/symbols.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="password_confirm" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        $('#form-update-password').on('submit', function(e) {
            e.preventDefault();

            const btn = $(this).find('button');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Updating...');

            $.ajax({
                url: '<?= site_url('admin/account/update-password') ?>',
                method: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    alert(res.message);
                    $('#form-update-password')[0].reset();
                },
                error: function(xhr) {
                    const res = xhr.responseJSON;
                    let msg = 'Error updating password';
                    if (res && res.errors) {
                        msg = Object.values(res.errors).join('\n');
                    }
                    alert(msg);
                },
                complete: function() {
                    btn.prop('disabled', false).text('Update Password');
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>