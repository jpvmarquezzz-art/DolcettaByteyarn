<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'HomeController::index', ['as' => 'home']);

$routes->get('login', 'AuthController::loginForm', ['as' => 'login', 'filter' => 'guest']);
$routes->post('login', 'AuthController::authenticate', ['as' => 'login.attempt', 'filter' => 'guest']);
$routes->post('logout', 'AuthController::logout', ['as' => 'logout', 'filter' => 'auth']);

$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('dashboard', 'DashboardController::index', ['as' => 'dashboard']);

    $routes->get('pos', 'PosController::index', ['as' => 'pos']);
    $routes->post('pos/record', 'PosController::record', ['as' => 'pos.record']);

    $routes->get('sales', 'SaleController::index', ['as' => 'sales']);

    $routes->get('products', 'ProductController::index', ['as' => 'products']);
    $routes->get('products/create', 'ProductController::create', ['as' => 'products.create']);
    $routes->post('products/store', 'ProductController::store', ['as' => 'products.store']);
    $routes->get('products/edit/(:num)', 'ProductController::edit/$1', ['as' => 'products.edit']);
    $routes->post('products/update/(:num)', 'ProductController::update/$1', ['as' => 'products.update']);
    $routes->post('products/delete/(:num)', 'ProductController::delete/$1', ['as' => 'products.delete']);

    $routes->get('customers', 'CustomerController::index', ['as' => 'customers']);
    $routes->get('customers/create', 'CustomerController::create', ['as' => 'customers.create']);
    $routes->post('customers/store', 'CustomerController::store', ['as' => 'customers.store']);
    $routes->get('customers/edit/(:num)', 'CustomerController::edit/$1', ['as' => 'customers.edit']);
    $routes->post('customers/update/(:num)', 'CustomerController::update/$1', ['as' => 'customers.update']);
    $routes->post('customers/delete/(:num)', 'CustomerController::delete/$1', ['as' => 'customers.delete']);

    $routes->get('staff', 'StaffController::index', ['as' => 'staff']);
    $routes->get('staff/create', 'StaffController::create', ['as' => 'staff.create']);
    $routes->post('staff/store', 'StaffController::store', ['as' => 'staff.store']);
    $routes->get('staff/edit/(:num)', 'StaffController::edit/$1', ['as' => 'staff.edit']);
    $routes->post('staff/update/(:num)', 'StaffController::update/$1', ['as' => 'staff.update']);
    $routes->post('staff/delete/(:num)', 'StaffController::delete/$1', ['as' => 'staff.delete']);
});
