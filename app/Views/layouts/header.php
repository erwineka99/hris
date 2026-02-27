<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'HRIS System' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
    <?= $this->renderSection('head') ?>
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= site_url('admin/dashboard') ?>">HRIS</a>
            <div class="navbar-text text-light ms-auto d-none d-lg-block">
                Welcome, <a href="<?= site_url('admin/account/profile') ?>" class="text-white text-decoration-none"><strong><?= auth()->user()->username ?></strong></a>
                <span class="badge bg-primary ms-2"><?= strtoupper(auth()->user()->getGroups()[0] ?? 'staff') ?></span>
            </div>

            <a href="<?= site_url('logout') ?>" class="btn btn-outline-danger btn-sm ms-3">Logout</a>
        </div>
    </nav>
    <?php if (session()->get('is_impersonating')) : ?>
        <div class="alert alert-warning text-center" style="margin-bottom: 0;">
            Kamu sedang login sebagai <strong><?= auth()->user()->username ?></strong>.
            <a href="<?= base_url('admin/stop-impersonate') ?>" class="btn btn-sm btn-danger">Kembali ke Admin</a>
        </div>
    <?php endif; ?>