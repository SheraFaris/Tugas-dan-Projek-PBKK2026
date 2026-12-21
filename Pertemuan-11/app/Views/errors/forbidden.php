<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>
<section class="account-page">
    <div class="empty-state">
        <p class="role-label">403</p>
        <h1>Akses ditolak</h1>
        <p>Role akun kamu tidak memiliki izin untuk mengakses halaman ini.</p>
        <a class="primary-button" href="<?= site_url(session()->get('role') === 'admin' ? 'admin/dashboard' : 'account') ?>">Kembali ke akun</a>
    </div>
</section>
<?= $this->endSection() ?>
