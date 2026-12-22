<?php

use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */

// Nonaktifkan auto-routing agar filter akses tidak dapat dilewati.
$routes->setAutoRoute(false);

// Halaman publik.
$routes->get('/', 'HomeController::index');
$routes->get('products', 'ProductController::index');
$routes->get('products/(:segment)', 'ProductController::detail/$1');

// Hanya pengunjung yang belum login.
$routes->get('login', 'AuthController::login', ['filter' => 'guest']);
$routes->post('login', 'AuthController::loginAction', ['filter' => 'guest']);
$routes->get('register', 'AuthController::register', ['filter' => 'guest']);
$routes->post('register', 'AuthController::registerAction', ['filter' => 'guest']);

// Kedua role dapat logout, tetapi hanya melalui POST + CSRF.
$routes->post('logout', 'AuthController::logout', ['filter' => 'role:admin,customer']);
$routes->get('account', 'AccountController::index', ['filter' => 'role:customer']);
$routes->get('admin', 'AdminController::dashboard', ['filter' => 'role:admin']);
$routes->get('admin/dashboard', 'AdminController::dashboard', ['filter' => 'role:admin']);

// Pertemuan 12: semua operasi CRUD hanya untuk administrator.
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('categories', 'Admin\CategoryController::index');
    $routes->get('categories/new', 'Admin\CategoryController::create');
    $routes->post('categories', 'Admin\CategoryController::store');
    $routes->get('categories/(:num)/edit', 'Admin\CategoryController::edit/$1');
    $routes->post('categories/(:num)/update', 'Admin\CategoryController::update/$1');
    $routes->post('categories/(:num)/delete', 'Admin\CategoryController::delete/$1');
    $routes->get('products', 'Admin\ProductController::index');
    $routes->get('products/new', 'Admin\ProductController::create');
    $routes->post('products', 'Admin\ProductController::store');
    $routes->get('products/(:num)/edit', 'Admin\ProductController::edit/$1');
    $routes->post('products/(:num)/update', 'Admin\ProductController::update/$1');
    $routes->post('products/(:num)/delete', 'Admin\ProductController::delete/$1');
});
