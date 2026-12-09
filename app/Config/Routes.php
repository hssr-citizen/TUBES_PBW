<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setDefaultNamespace('App\\Controllers');
$routes->setDefaultController('AuthController');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

$routes->get('/', 'AuthController::index');
$routes->get('login', 'AuthController::index');
$routes->post('login', 'AuthController::login');
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);

$routes->group('app', ['filter' => 'auth'], static function ($routes): void {
    $routes->get('/', 'DashboardController::index');

    $routes->group('categories', static function ($routes): void {
        $routes->get('/', 'CategoriesController::index', ['filter' => 'role:staff,manager,owner']);
        $routes->get('new', 'CategoriesController::new', ['filter' => 'role:manager,owner']);
        $routes->post('/', 'CategoriesController::create', ['filter' => 'role:manager,owner']);
        $routes->get('(:num)/edit', 'CategoriesController::edit/$1', ['filter' => 'role:manager,owner']);
        $routes->post('(:num)', 'CategoriesController::update/$1', ['filter' => 'role:manager,owner']);
        $routes->post('(:num)/status', 'CategoriesController::toggleStatus/$1', ['filter' => 'role:manager,owner']);
        $routes->post('(:num)/delete', 'CategoriesController::delete/$1', ['filter' => 'role:manager,owner']);
    });

    $routes->group('products', static function ($routes): void {
        $routes->get('/', 'ProductsController::index', ['filter' => 'role:staff,manager,owner']);
        $routes->get('new', 'ProductsController::new', ['filter' => 'role:manager,owner']);
        $routes->post('/', 'ProductsController::create', ['filter' => 'role:manager,owner']);
        $routes->get('(:num)/edit', 'ProductsController::edit/$1', ['filter' => 'role:manager,owner']);
        $routes->post('(:num)', 'ProductsController::update/$1', ['filter' => 'role:manager,owner']);
        $routes->post('(:num)/status', 'ProductsController::toggleStatus/$1', ['filter' => 'role:manager,owner']);
        $routes->post('(:num)/delete', 'ProductsController::delete/$1', ['filter' => 'role:manager,owner']);
    });

    $routes->group('stock', static function ($routes): void {
        $routes->get('/', 'InventoryController::index', ['filter' => 'role:staff,manager,owner']);
        $routes->get('new', 'InventoryController::new', ['filter' => 'role:staff,manager,owner']);
        $routes->post('inbound', 'InventoryController::inbound', ['filter' => 'role:staff,manager,owner']);
        $routes->post('outbound', 'InventoryController::outbound', ['filter' => 'role:staff,manager,owner']);
        $routes->post('transfer', 'InventoryController::transfer', ['filter' => 'role:staff,manager,owner']);
    });

    $routes->group('loans', ['filter' => 'role:staff,manager,owner'], static function ($routes): void {
        $routes->get('/', 'LoansController::index');
        $routes->get('new', 'LoansController::new');
        $routes->post('/', 'LoansController::create');
        $routes->post('(:num)/return', 'LoansController::return/$1');
    });

    $routes->group('adjustments', static function ($routes): void {
        $routes->get('/', 'AdjustmentsController::index', ['filter' => 'role:staff,manager,owner']);
        $routes->get('new', 'AdjustmentsController::new', ['filter' => 'role:staff,manager,owner']);
        $routes->post('/', 'AdjustmentsController::create', ['filter' => 'role:staff,manager,owner']);
        $routes->post('(:num)/approve', 'AdjustmentsController::approve/$1', ['filter' => 'role:manager,owner']);
        $routes->post('(:num)/reject', 'AdjustmentsController::reject/$1', ['filter' => 'role:manager,owner']);
        $routes->post('transactions/(:num)/approve', 'AdjustmentsController::approveTransaction/$1', ['filter' => 'role:manager,owner']);
        $routes->post('transactions/(:num)/reject', 'AdjustmentsController::rejectTransaction/$1', ['filter' => 'role:manager,owner']);
    });


    $routes->get('reports', 'ReportsController::index', ['filter' => 'role:manager,owner']);
    $routes->get('users', 'UsersController::index', ['filter' => 'role:owner']);
    $routes->get('users/new', 'UsersController::new', ['filter' => 'role:owner']);
    $routes->post('users', 'UsersController::create', ['filter' => 'role:owner']);
    $routes->post('users/(:num)/role', 'UsersController::changeRole/$1', ['filter' => 'role:owner']);
    $routes->post('users/(:num)/status', 'UsersController::toggleStatus/$1', ['filter' => 'role:owner']);
});
