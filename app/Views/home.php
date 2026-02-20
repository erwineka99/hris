<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h4 class="mb-0">Welcome to HRIS Boilerplate</h4>
            </div>
            <div class="card-body">
                <p class="lead">This is a boilerplate application built with CodeIgniter 4 and jQuery.</p>
                <hr>
                <div class="d-grid gap-2">
                    <button id="test-btn" class="btn btn-primary btn-lg">
                        Test jQuery Integration
                    </button>
                </div>
                <div id="response-area"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5>Employees</h5>
                <p>Manage employee records efficiently.</p>
                <a href="#" class="btn btn-outline-primary btn-sm">View List</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5>Attendance</h5>
                <p>Track daily attendance and leaves.</p>
                <a href="#" class="btn btn-outline-success btn-sm">Check Log</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5>Payroll</h5>
                <p>Process salaries and generate payslips.</p>
                <a href="#" class="btn btn-outline-warning btn-sm">Process</a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
