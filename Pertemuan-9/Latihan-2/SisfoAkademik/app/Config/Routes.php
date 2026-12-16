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
    'administrator/prodi',
    'Administrator\Prodi::index'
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

// Menampilkan form tambah Prodi
$routes->get(
    'administrator/prodi/tambah_prodi',
    'Administrator\Prodi::tambah_prodi'
);

// Memproses form tambah Prodi
$routes->post(
    'administrator/prodi/tambah_prodi_aksi',
    'Administrator\Prodi::tambah_prodi_aksi'
);

// Menampilkan form UPDATE Prodi
$routes->get(
    'administrator/prodi/update/(:num)',
    'Administrator\Prodi::update/$1'
);

// Memproses UPDATE Prodi
$routes->post(
    'administrator/prodi/update_aksi',
    'Administrator\Prodi::update_aksi'
);

// DELETE Prodi
$routes->get(
    'administrator/prodi/delete/(:num)',
    'Administrator\Prodi::delete/$1'
);

// READ Mata Kuliah
$routes->get(
    'administrator/matakuliah',
    'Administrator\Matakuliah::index'
);

// Menampilkan form tambah Mata Kuliah
$routes->get(
    'administrator/matakuliah/tambah_matakuliah',
    'Administrator\Matakuliah::tambah_matakuliah'
);

// Memproses form tambah Mata Kuliah
$routes->post(
    'administrator/matakuliah/tambah_matakuliah_aksi',
    'Administrator\Matakuliah::tambah_matakuliah_aksi'
);

// Detail Mata Kuliah
$routes->get(
    'administrator/matakuliah/detail/(:segment)',
    'Administrator\Matakuliah::detail/$1'
);

// Menampilkan form edit Mata Kuliah
$routes->get(
    'administrator/matakuliah/update/(:segment)',
    'Administrator\Matakuliah::update/$1'
);

// Memproses perubahan Mata Kuliah
$routes->post(
    'administrator/matakuliah/update_aksi',
    'Administrator\Matakuliah::update_aksi'
);

$routes->get(
    'administrator/matakuliah/delete/(:segment)',
    'Administrator\Matakuliah::delete/$1'
);

$routes->get(
    'administrator/mahasiswa',
    'Administrator\Mahasiswa::index'
);

$routes->get(
    'administrator/mahasiswa/detail/(:num)',
    'Administrator\Mahasiswa::detail/$1'
);

$routes->get(
    'administrator/mahasiswa/tambah_mahasiswa',
    'Administrator\Mahasiswa::tambah_mahasiswa'
);

$routes->post(
    'administrator/mahasiswa/tambah_mahasiswa_aksi',
    'Administrator\Mahasiswa::tambah_mahasiswa_aksi'
);

$routes->get(
    'administrator/mahasiswa/update/(:num)',
    'Administrator\Mahasiswa::update/$1'
);

$routes->post(
    'administrator/mahasiswa/update_mahasiswa_aksi',
    'Administrator\Mahasiswa::update_mahasiswa_aksi'
);

$routes->get(
    'administrator/mahasiswa/delete/(:num)',
    'Administrator\Mahasiswa::delete/$1'
);

// Tahun Akademik
$routes->get(
    'administrator/tahun_akademik',
    'Administrator\Tahun_akademik::index'
);

// Menampilkan form tambah Tahun Akademik
$routes->get(
    'administrator/tahun_akademik/tambah_tahun_akademik',
    'Administrator\Tahun_akademik::tambah_tahun_akademik'
);

// Memproses form tambah Tahun Akademik
$routes->post(
    'administrator/tahun_akademik/tambah_tahun_akademik_aksi',
    'Administrator\Tahun_akademik::tambah_tahun_akademik_aksi'
);

// Menampilkan form UPDATE Tahun Akademik
$routes->get(
    'administrator/tahun_akademik/update/(:num)',
    'Administrator\Tahun_akademik::update/$1'
);

// Memproses UPDATE Tahun Akademik
$routes->post(
    'administrator/tahun_akademik/update_aksi',
    'Administrator\Tahun_akademik::update_aksi'
);

// DELETE Tahun Akademik
$routes->get(
    'administrator/tahun_akademik/delete/(:num)',
    'Administrator\Tahun_akademik::delete/$1'
);

// Menampilkan halaman KRS
$routes->get(
    'administrator/krs',
    'Administrator\Krs::index'
);

// Memproses form masuk KRS
$routes->post(
    'administrator/krs/krs_aksi',
    'Administrator\Krs::krs_aksi'
);

// Menampilkan form tambah KRS
$routes->get(
    'administrator/krs/tambah_krs/(:segment)/(:num)',
    'Administrator\Krs::tambah_krs/$1/$2'
);

// Memproses penyimpanan data KRS
$routes->post(
    'administrator/krs/tambah_krs_aksi',
    'Administrator\Krs::tambah_krs_aksi'
);

// Menampilkan form Update KRS
$routes->get(
    'administrator/krs/update/(:num)',
    'Administrator\Krs::update/$1'
);

// Memproses Update KRS
$routes->post(
    'administrator/krs/update_aksi',
    'Administrator\Krs::update_aksi'
);

$routes->post(
    'administrator/krs/delete/(:num)',
    'Administrator\Krs::delete/$1'
);

// Menampilkan daftar KRS melalui GET
$routes->get(
    'administrator/krs/daftar/(:segment)/(:num)',
    'Administrator\Krs::daftar/$1/$2'
);
/*$routes->get('/hello', 'Hello::index');
*/