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
    // $routes->get('leave', 'Leave::index');
    // $routes->get('bonus', 'Bonus::index');
    $routes->get('leave', 'Leave::index');
    $routes->post('leave/store', 'Leave::store');


    $routes->get('leave/manage', 'Leave::manage');
    $routes->post('leave/approve', 'Leave::updateStatus');

    $routes->get('leave-allowance', 'LeaveAllowance::index');
    $routes->post('leave-allowance/store', 'LeaveAllowance::store');
});
