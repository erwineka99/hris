<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// app/Config/Routes.php

$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');
$routes->post('auth/login', 'Auth::login');
$routes->get('auth/logout', 'Auth::logout');

// Group all HRIS routes under the 'auth' filter
$routes->group('admin', ['filter' => 'auth'], function ($routes) {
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
});
