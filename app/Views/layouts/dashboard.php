<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'HRIS' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?= $this->renderSection('head') ?>
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/admin/dashboard">HRIS</a>
            <div class="navbar-text text-light">
                <?php if (isset($user_profile)): ?>
                    Welcome, <strong><?= $user_profile['full_name'] ?? $user_profile['username'] ?></strong>
                    <span class="badge bg-primary ms-2"><?= strtoupper($user_profile['role']) ?></span>
                <?php else: ?>
                    Welcome, <strong><?= session()->get('username') ?></strong>
                    <span class="badge bg-primary ms-2"><?= strtoupper(session()->get('role')) ?></span>
                <?php endif; ?>
            </div>
            <a href="/auth/logout" class="btn btn-outline-danger btn-sm ms-auto">Logout</a>
        </div>
    </nav>

    <div class="container mt-4">
        <?= $this->renderSection('content') ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>

</body>

</html>