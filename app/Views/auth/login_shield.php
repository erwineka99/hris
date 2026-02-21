<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>HRIS - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4">HRIS Login (Shield)</h3>

                        <?php if (session('error')) : ?>
                            <div class="alert alert-danger"><?= session('error') ?></div>
                        <?php endif ?>

                        <?php if (session('errors')) : ?>
                            <div class="alert alert-danger">
                                <ul>
                                    <?php foreach (session('errors') as $error) : ?>
                                        <li><?= $error ?></li>
                                    <?php endforeach ?>
                                </ul>
                            </div>
                        <?php endif ?>

                        <form action="<?= url_to('login') ?>" method="post">
                            <?= csrf_field() ?>

                            <!-- Email / Username -->
                            <div class="mb-3">
                                <label for="floatingInput">Email or Username</label>
                                <input type="text" class="form-control" name="login" inputmode="email" autocomplete="username" placeholder="Email or Username" value="<?= old('login') ?>" required>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="floatingPassword">Password</label>
                                <input type="password" class="form-control" name="password" autocomplete="current-password" placeholder="Password" required>
                            </div>

                            <!-- Remember me -->
                            <?php if (setting('Auth.sessionConfig')['allowRemembering']): ?>
                                <div class="form-check mb-3">
                                    <label class="form-check-label">
                                        <input type="checkbox" name="remember" class="form-check-input" <?php if (old('remember')): ?> checked<?php endif ?>>
                                        Remember me
                                    </label>
                                </div>
                            <?php endif; ?>

                            <div class="d-grid col-12 mx-auto m-3">
                                <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                            </div>

                            <?php if (setting('Auth.allowMagicLinkLogins')) : ?>
                                <p class="text-center">
                                    <a href="<?= url_to('magic-link') ?>">Forgot Password?</a>
                                </p>
                            <?php endif ?>

                        </form>
                    </div>
                </div>
                <p class="text-center mt-3 text-muted">&copy; 2026 HRIS System</p>
            </div>
        </div>
    </div>
</body>

</html>