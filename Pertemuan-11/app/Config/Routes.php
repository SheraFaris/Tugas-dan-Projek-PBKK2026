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
