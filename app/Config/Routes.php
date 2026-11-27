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

    $routes->group('categories', ['filter' => 'role:staff,manager,owner'], static function ($routes): void {
        $routes->get('/', 'CategoriesController::index');
        $routes->get('new', 'CategoriesController::new');
        $routes->post('/', 'CategoriesController::create');
        $routes->get('(:num)/edit', 'CategoriesController::edit/$1');
        $routes->post('(:num)', 'CategoriesController::update/$1');
        $routes->post('(:num)/status', 'CategoriesController::toggleStatus/$1');
        $routes->post('(:num)/delete', 'CategoriesController::delete/$1');
    });

    $routes->group('products', ['filter' => 'role:staff,manager,owner'], static function ($routes): void {
        $routes->get('/', 'ProductsController::index');
        $routes->get('new', 'ProductsController::new');
        $routes->post('/', 'ProductsController::create');
        $routes->get('(:num)/edit', 'ProductsController::edit/$1');
        $routes->post('(:num)', 'ProductsController::update/$1');
        $routes->post('(:num)/status', 'ProductsController::toggleStatus/$1');
        $routes->post('(:num)/delete', 'ProductsController::delete/$1');
    });

    $routes->group('stock', ['filter' => 'role:staff,manager,owner'], static function ($routes): void {
        $routes->get('/', 'InventoryController::index');
        $routes->get('new', 'InventoryController::new');
        $routes->post('inbound', 'InventoryController::inbound');
        $routes->post('outbound', 'InventoryController::outbound');
        $routes->post('transfer', 'InventoryController::transfer');
    });

    $routes->group('sales', ['filter' => 'role:staff,manager,owner'], static function ($routes): void {
        $routes->get('/', 'SalesController::index');
        $routes->get('new', 'SalesController::new');
        $routes->post('/', 'SalesController::create');
    });

    $routes->group('loans', ['filter' => 'role:staff,manager,owner'], static function ($routes): void {
        $routes->get('/', 'LoansController::index');
        $routes->get('new', 'LoansController::new');
        $routes->post('/', 'LoansController::create');
        $routes->post('(:num)/return', 'LoansController::return/$1');
    });

    $routes->group('adjustments', ['filter' => 'role:staff,manager,owner'], static function ($routes): void {
        $routes->get('/', 'AdjustmentsController::index');
        $routes->get('new', 'AdjustmentsController::new');
        $routes->post('/', 'AdjustmentsController::create');
        $routes->post('(:num)/approve', 'AdjustmentsController::approve/$1', ['filter' => 'role:manager,owner']);
        $routes->post('(:num)/reject', 'AdjustmentsController::reject/$1', ['filter' => 'role:manager,owner']);
    });

    $routes->get('reports', 'ReportsController::index', ['filter' => 'role:manager,owner']);
    $routes->get('users', 'UsersController::index', ['filter' => 'role:owner']);
    $routes->get('users/new', 'UsersController::new', ['filter' => 'role:owner']);
    $routes->post('users', 'UsersController::create', ['filter' => 'role:owner']);
    $routes->post('users/(:num)/role', 'UsersController::changeRole/$1', ['filter' => 'role:owner']);
    $routes->post('users/(:num)/status', 'UsersController::toggleStatus/$1', ['filter' => 'role:owner']);
});
