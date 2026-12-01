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
/*$routes->get('/hello', 'Hello::index');
*/