<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= esc($title ?? 'Toko Online') ?></title>
<link href="<?= base_url('vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
<style>.sidebar{background:linear-gradient(180deg,#4e73df 10%,#224abe 100%)}.product-img{height:190px;object-fit:cover}.content-wrap{min-height:75vh}.sidebar .nav-item .nav-link{padding:.85rem 1rem}</style>
</head><body id="page-top"><div id="wrapper">
<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">
<a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('/') ?>"><div class="sidebar-brand-icon"><i class="fas fa-store"></i></div><div class="sidebar-brand-text mx-3">TOKO ONLINE</div></a><hr class="sidebar-divider my-0">
<li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>"><i class="fas fa-fw fa-home"></i><span>Beranda Toko</span></a></li>
<?php if((session('user')['role'] ?? null)==='admin'): ?>
<li class="nav-item"><a class="nav-link" href="<?= site_url('admin') ?>"><i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a></li>
<li class="nav-item"><a class="nav-link" href="<?= site_url('admin/produk') ?>"><i class="fas fa-box"></i><span>Data Produk</span></a></li>
<li class="nav-item"><a class="nav-link" href="<?= site_url('admin/kategori') ?>"><i class="fas fa-list"></i><span>Kategori</span></a></li>
<li class="nav-item"><a class="nav-link" href="<?= site_url('admin/pesanan') ?>"><i class="fas fa-receipt"></i><span>Pesanan / Invoice</span></a></li>
<?php else: ?>
<li class="nav-item"><a class="nav-link" href="<?= site_url('keranjang') ?>"><i class="fas fa-shopping-cart"></i><span>Keranjang</span></a></li>
<li class="nav-item"><a class="nav-link" href="<?= site_url('invoice') ?>"><i class="fas fa-file-invoice"></i><span>Invoice Saya</span></a></li>
<?php endif; ?>
<hr class="sidebar-divider"><div class="text-center d-none d-md-inline"><button class="rounded-circle border-0" id="sidebarToggle"></button></div>
</ul><div id="content-wrapper" class="d-flex flex-column"><div id="content">
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
<form class="form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search" action="<?= site_url('/') ?>"><div class="input-group"><input name="q" class="form-control bg-light border-0 small" placeholder="Cari produk..." aria-label="Search"><div class="input-group-append"><button class="btn btn-primary"><i class="fas fa-search fa-sm"></i></button></div></div></form>
<ul class="navbar-nav ml-auto"><li class="nav-item"><a class="nav-link" href="<?= site_url('keranjang') ?>"><i class="fas fa-shopping-cart"></i> Keranjang</a></li><div class="topbar-divider d-none d-sm-block"></div>
<li class="nav-item dropdown no-arrow"><a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown"><span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= esc((session('user')['name'] ?? null) ?? 'Pengunjung') ?></span><i class="fas fa-user-circle fa-lg"></i></a><div class="dropdown-menu dropdown-menu-right shadow"><a class="dropdown-item" href="<?= site_url('invoice') ?>">Invoice Saya</a><div class="dropdown-divider"></div><?php if(session('user')): ?><a class="dropdown-item" href="<?= site_url('logout') ?>">Logout</a><?php else: ?><a class="dropdown-item" href="<?= site_url('login') ?>">Login</a><?php endif; ?></div></li></ul></nav>
<div class="container-fluid content-wrap">
<?php if($msg=session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc($msg) ?></div><?php endif; ?>
<?php if($msg=session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc($msg) ?></div><?php endif; ?>
