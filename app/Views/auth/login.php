<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HRIS - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4">HRIS Login</h3>
                        
                        <div id="login-alert" class="alert alert-danger d-none"></div>

                        <form id="login-form">
                            <div class="mb-3">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" id="btn-login" class="btn btn-primary w-100">
                                <span id="btn-text">Sign In</span>
                            </button>
                        </form>
                    </div>
                </div>
                <p class="text-center mt-3 text-muted">&copy; 2026 HRIS System</p>
            </div>
        </div>
    </div>

    <script src="<?= base_url('js/auth.js') ?>"></script>
</body>
</html>