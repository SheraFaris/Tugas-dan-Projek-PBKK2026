<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */
$routes->setAutoRoute(false);
$routes->get('/', 'Ticket::home');
$routes->get('schedule/(:num)', 'Ticket::schedule/$1');
$routes->get('check', 'Ticket::check');
$routes->get('login', 'Ticket::login');
$routes->get('register', 'Ticket::register');
$routes->get('account', 'Ticket::account');
$routes->get('profile', 'Ticket::profile');
$routes->get('booking/(:num)', 'Ticket::detail/$1');
$routes->get('ticket/(:num)', 'Ticket::ticket/$1');
$routes->get('ticket/(:num)/pdf', 'Ticket::pdf/$1');
$routes->get('qr/(:num)', 'Ticket::qr/$1');
$routes->get('proof/(:num)', 'Ticket::proof/$1');
$routes->get('admin', 'Admin::index');
$routes->get('admin/manage/(:segment)', 'Admin::manage/$1');
$routes->get('admin/manage/(:segment)/(:num)', 'Admin::manage/$1/$2');
$routes->get('admin/bookings', 'Admin::bookings');
$routes->get('admin/payments', 'Admin::payments');
$routes->get('admin/report', 'Admin::report');
$routes->get('admin/report/csv', 'Admin::csv');
$routes->group('', ['filter'=>'csrf'], static function($routes) {
    $routes->post('login', 'Ticket::authenticate');
    $routes->post('register', 'Ticket::createAccount');
    $routes->post('logout', 'Ticket::logout');
    $routes->post('profile', 'Ticket::saveProfile');
    $routes->post('password', 'Ticket::password');
    $routes->post('book/(:num)', 'Ticket::book/$1');
    $routes->post('payment/(:num)', 'Ticket::payment/$1');
    $routes->post('cancel/(:num)', 'Ticket::cancel/$1');
    $routes->post('admin/manage/(:segment)', 'Admin::save/$1');
    $routes->post('admin/manage/(:segment)/(:num)', 'Admin::save/$1/$2');
    $routes->post('admin/delete/(:segment)/(:num)', 'Admin::delete/$1/$2');
    $routes->post('admin/decision/(:num)', 'Admin::decision/$1');
});
