<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>HRIS - Magic Link Sent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body p-4 text-center">
                        <h3 class="mb-4">Check Your Email</h3>
                        <div class="mb-4">
                            <i class="bi bi-envelope-check text-success" style="font-size: 3rem;"></i>
                        </div>
                        <p>We've sent a magic login link to your email address. It will expire in 1 hour.</p>
                        <p class="small text-muted">If you don't see it, please check your spam folder.</p>

                        <div class="d-grid col-12 mx-auto mt-4">
                            <a href="<?= url_to('login') ?>" class="btn btn-primary">Back to Login</a>
                        </div>
                    </div>
                </div>
                <p class="text-center mt-3 text-muted">&copy; 2026 HRIS System</p>
            </div>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</body>

</html>