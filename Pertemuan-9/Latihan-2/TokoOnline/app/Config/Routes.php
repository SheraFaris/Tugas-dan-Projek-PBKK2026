<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Shop::index');
$routes->get('produk/(:num)', 'Shop::detail/$1');
$routes->get('kategori/(:num)', 'Shop::category/$1');

$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::saveRegister');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('logout', 'Auth::logout');

$routes->group('keranjang', static function($routes) {
    $routes->get('/', 'Cart::index');
    $routes->post('tambah/(:num)', 'Cart::add/$1');
    $routes->post('ubah/(:num)', 'Cart::update/$1');
    $routes->post('hapus/(:num)', 'Cart::remove/$1');
});
$routes->group('checkout', static function($routes) {
    $routes->get('/', 'Checkout::index');
    $routes->post('/', 'Checkout::process');
});
$routes->get('invoice', 'Orders::mine');
$routes->get('invoice/(:num)', 'Orders::detail/$1');

$routes->group('admin', ['filter' => 'auth:admin'], static function($routes) {
    $routes->get('/', 'Admin\\Dashboard::index');
    $routes->get('produk', 'Admin\\Products::index');
    $routes->match(['get','post'], 'produk/tambah', 'Admin\\Products::create');
    $routes->match(['get','post'], 'produk/edit/(:num)', 'Admin\\Products::edit/$1');
    $routes->post('produk/hapus/(:num)', 'Admin\\Products::delete/$1');
    $routes->get('kategori', 'Admin\\Categories::index');
    $routes->post('kategori/simpan', 'Admin\\Categories::save');
    $routes->post('kategori/hapus/(:num)', 'Admin\\Categories::delete/$1');
    $routes->get('pesanan', 'Admin\\Orders::index');
    $routes->get('pesanan/(:num)', 'Admin\\Orders::detail/$1');
    $routes->post('pesanan/status/(:num)', 'Admin\\Orders::status/$1');
});
