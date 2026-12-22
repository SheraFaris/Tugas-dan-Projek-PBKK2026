<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>
<section class="account-page">
    <?= $this->include('admin/menu') ?>
    <?= $this->include('partials/flash') ?>
    <div class="account-heading">
        <div><p class="auth-muted">Panel administrator</p><h1>Dashboard admin</h1><p>Halo, <?= esc(session()->get('user_name')) ?>.</p></div>
        <a class="primary-button" href="<?= site_url('/') ?>">Lihat toko</a>
    </div>
    <div class="admin-stats">
        <div class="account-panel"><p>Total produk</p><strong><?= esc($productCount) ?></strong></div>
        <div class="account-panel"><p>Total kategori</p><strong><?= esc($categoryCount) ?></strong></div>
        <div class="account-panel"><p>Total customer</p><strong><?= esc($customerCount) ?></strong></div>
    </div>
    <div class="crud-actions crud-dashboard-actions">
        <a class="primary-button" href="<?= site_url('admin/products') ?>">Kelola produk</a>
        <a class="crud-edit" href="<?= site_url('admin/categories') ?>">Kelola kategori</a>
    </div>
    <section class="account-panel">
        <h2>Informasi administrator</h2>
        <dl class="account-details">
            <dt>Nama</dt><dd><?= esc(session()->get('user_name')) ?></dd>
            <dt>Email</dt><dd><?= esc(session()->get('user_email')) ?></dd>
            <dt>Role</dt><dd><span class="role-label">Admin</span></dd>
        </dl>
    </section>
</section>
<?= $this->endSection() ?>
