<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */
$routes->setAutoRoute(false);
$routes->group('', ['filter' => 'csrf'], static function ($routes) {
    $routes->get('/', 'Siakad::index');
    $routes->get('login', 'Siakad::login');
    $routes->post('login', 'Siakad::authenticate');
    $routes->post('logout', 'Siakad::logout');
    $routes->get('dashboard', 'Siakad::dashboard');
    $routes->get('master/(:segment)', 'Siakad::master/$1');
    $routes->get('master/(:segment)/edit/(:segment)', 'Siakad::master/$1/$2');
    $routes->post('master/(:segment)/save', 'Siakad::saveMaster/$1');
    $routes->post('master/(:segment)/delete', 'Siakad::deleteMaster/$1');
    $routes->get('akun', 'Siakad::accounts');
    $routes->post('akun/save', 'Siakad::saveAccount');
    $routes->get('penugasan', 'Siakad::assignments');
    $routes->post('penugasan/save', 'Siakad::saveAssignment');
    $routes->post('penugasan/delete', 'Siakad::deleteAssignment');
    $routes->get('krs', 'Siakad::krs');
    $routes->post('krs/add', 'Siakad::addKrs');
    $routes->post('krs/status', 'Siakad::statusKrs');
    $routes->post('krs/delete', 'Siakad::deleteKrs');
    $routes->get('nilai', 'Siakad::grades');
    $routes->post('nilai/save', 'Siakad::saveGrade');
    $routes->get('profil', 'Siakad::profile');
    $routes->post('profil/password', 'Siakad::password');
    $routes->get('administrator/auth', 'Siakad::login');
    $routes->get('administrator/dashboard', 'Siakad::dashboard');
});
