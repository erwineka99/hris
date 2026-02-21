<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>HRIS - Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4">Reset Password</h3>
                        <p class="text-muted text-center small">Enter your email and we will send a login link to reset your password.</p>

                        <?php if (session('error')) : ?>
                            <div class="alert alert-danger"><?= session('error') ?></div>
                        <?php endif ?>

                        <form action="<?= url_to('magic-link') ?>" method="post">
                            <?= csrf_field() ?>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="floatingInput">Email address</label>
                                <input type="email" class="form-control" name="email" inputmode="email" autocomplete="email" placeholder="email@example.com" value="<?= old('email', auth()->user()->email ?? null) ?>" required>
                            </div>

                            <div class="d-grid col-12 mx-auto m-3">
                                <button type="submit" class="btn btn-primary btn-block">Send Reset Email Link</button>
                            </div>

                            <p class="text-center">
                                <a href="<?= url_to('login') ?>">Back to Login</a>
                            </p>

                        </form>
                    </div>
                </div>
                <p class="text-center mt-3 text-muted">&copy; 2026 HRIS System</p>
            </div>
        </div>
    </div>
</body>

</html>