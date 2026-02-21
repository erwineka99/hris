<?= $this->include('layouts/header') ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-3">
            <?= $this->include('layouts/sidebar') ?>
        </div>
        <div class="col-md-9">
            <?= $this->renderSection('content') ?>
        </div>
    </div>
</div>

<?= $this->include('layouts/footer') ?>