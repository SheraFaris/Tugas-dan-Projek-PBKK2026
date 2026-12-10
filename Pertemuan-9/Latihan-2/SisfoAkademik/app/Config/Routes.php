<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/welcome', 'Welcome::index');
$routes->get(
    'administrator/dashboard',
    'Administrator\Dashboard::index'
);

$routes->get(
    'administrator/auth',
    'Administrator\Auth::index'
);

$routes->post(
    'administrator/auth/proses_login',
    'Administrator\Auth::proses_login'
);

$routes->get(
    'administrator/auth/logout',
    'Administrator\Auth::logout'
);

$routes->get(
    'administrator/jurusan',
    'Administrator\Jurusan::index'
);

$routes->get(
    'administrator/jurusan/input',
    'Administrator\Jurusan::input'
);


// Memproses form tambah Jurusan
$routes->post(
    'administrator/jurusan/input_aksi',
    'Administrator\Jurusan::input_aksi'
);

// Menampilkan form UPDATE Jurusan
$routes->get(
    'administrator/jurusan/update/(:num)',
    'Administrator\Jurusan::update/$1'
);

// Memproses UPDATE Jurusan
$routes->post(
    'administrator/jurusan/update_aksi',
    'Administrator\Jurusan::update_aksi'
);

// DELETE Jurusan
$routes->get(
    'administrator/jurusan/delete/(:num)',
    'Administrator\Jurusan::delete/$1'
);
/*$routes->get('/hello', 'Hello::index');
*/