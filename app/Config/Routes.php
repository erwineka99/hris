<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// app/Config/Routes.php

$routes->get('/', 'Dashboard::index'); // Shield will redirect to login if not authenticated

// Override Shield's login POST FIRST so it takes priority (CI4 matches first registered route)
$routes->post('login', 'LoginController::loginAction');

service('auth')->routes($routes);


// Group all HRIS routes under the 'session' filter (Shield)
$routes->group('admin', ['filter' => 'session'], function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('get_stats', 'Dashboard::get_stats');
    $routes->get('bonus', 'Bonus::index');
    $routes->post('bonus/store', 'Bonus::store');
    $routes->post('bonus/storeRule', 'Bonus::storeRule');
    $routes->get('bonus/deleteRule/(:num)', 'Bonus::deleteRule/$1');
    $routes->get('bonus/calculate', 'Bonus::calculate');
    $routes->post('bonus/run-calculation', 'Bonus::runCalculation');
    $routes->post('bonus/approve', 'Bonus::approveCalculation');
    $routes->get('bonus/export/(:num)', 'Bonus::exportExcel/$1');
    $routes->get('bonus/slip/(:num)', 'Bonus::generateSlip/$1');
    $routes->get('audit-logs', 'AuditLog::index');
    $routes->get('leave', 'Leave::index');
    $routes->post('leave/store', 'Leave::store');


    $routes->get('leave/manage', 'Leave::manage');
    $routes->post('leave/approve', 'Leave::updateStatus');

    $routes->get('leave-allowance', 'LeaveAllowance::index');
    $routes->post('leave-allowance/store', 'LeaveAllowance::store');

    $routes->get('kpi', 'Kpi::index');
    $routes->post('kpi/store', 'Kpi::store');
    $routes->get('kpi/input/(:num)', 'Kpi::input/$1');
    $routes->get('kpi/history/(:num)', 'Kpi::history/$1');

    $routes->get('employee', 'Employee::index');
    $routes->get('employee/create', 'Employee::create');
    $routes->post('employee/store', 'Employee::store');
    $routes->get('employee/edit/(:num)', 'Employee::edit/$1');
    $routes->post('employee/update/(:num)', 'Employee::update/$1');

    $routes->get('attendance', 'Attendance\Attendance::index');
    $routes->post('attendance/save', 'Attendance\Attendance::save_attendance');
    $routes->get('attend-dashboard','Attendance\AttendanceDashboard::index');

    $routes->get('loginas/(:num)', 'Admin\Impersonation::index/$1');
    $routes->get('stop-impersonate', 'Admin\Impersonation::stop');

    $routes->get('account/profile', 'Account::profile');
    $routes->post('account/update-password', 'Account::updatePassword');
});
